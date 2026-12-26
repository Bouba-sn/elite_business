<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request): Response
    {
        $products = Database::fetchAll(
            "SELECT p.*, c.name as category_name, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             ORDER BY p.id DESC"
        );

        return $this->view('admin/products/index', [
            'metaTitle' => 'Gestion du Catalogue & Produits | Elite Business',
            'products' => $products
        ], 'layouts/admin');
    }

    public function create(Request $request): Response
    {
        $categories = Database::fetchAll("SELECT * FROM categories ORDER BY name ASC");
        $brands = Database::fetchAll("SELECT * FROM brands ORDER BY name ASC");

        return $this->view('admin/products/create', [
            'metaTitle' => 'Ajouter un Produit | Elite Business',
            'categories' => $categories,
            'brands' => $brands
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        // Auto-generate SKU if omitted
        if (!$request->input('sku')) {
            $name = (string) $request->input('name', 'PROD');
            $prefix = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3)) ?: 'EB';
            $_POST['sku'] = $prefix . '-' . rand(1000, 9999);
        }

        $validated = $this->validate($request, [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|integer',
            'brand_id' => 'nullable|integer',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $slug = slugify($validated['name']);
        $i = 1;
        while (Database::value("SELECT COUNT(*) FROM products WHERE slug = :s", ['s' => $slug]) > 0) {
            $slug = slugify($validated['name']) . '-' . (++$i);
        }

        $validated['slug'] = $slug;
        $validated['status'] = 'published';
        $validated['is_popular'] = $request->input('is_popular') ? 1 : 0;
        $validated['is_featured'] = $request->input('is_featured') ? 1 : 0;
        $validated['is_promo'] = $request->input('is_promo') ? 1 : 0;
        $validated['min_stock'] = 2;

        // Image upload handling
        $file = $request->file('image');
        $mainImage = 'products/sneakers-3d.png';

        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts, true)) {
                $targetDir = dirname(__DIR__, 3) . '/public/assets/images/products';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                $filename = 'prod_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
                    $mainImage = 'products/' . $filename;
                }
            }
        }
        $validated['main_image'] = $mainImage;

        $id = Product::create($validated);

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Produit créé avec succès !',
                'redirect' => route('admin.products')
            ]);
        }

        $this->success("Le produit « {$validated['name']} » a été ajouté au catalogue avec succès !");
        return $this->redirect(route('admin.products'));
    }

    public function edit(Request $request, int|string $id): Response
    {
        $id = (int) $id;
        $product = Product::find($id);
        if (!$product) {
            $this->abort(404, 'Produit introuvable.');
        }

        $categories = Database::fetchAll("SELECT * FROM categories ORDER BY name ASC");
        $brands = Database::fetchAll("SELECT * FROM brands ORDER BY name ASC");

        return $this->view('admin/products/edit', [
            'metaTitle' => "Modifier {$product['name']} | Elite Business",
            'product' => $product,
            'categories' => $categories,
            'brands' => $brands
        ], 'layouts/admin');
    }

    public function update(Request $request, int|string $id): Response
    {
        $id = (int) $id;
        $product = Product::find($id);
        if (!$product) {
            $this->abort(404, 'Produit introuvable.');
        }

        $validated = $this->validate($request, [
            'name' => 'required|string|max:255',
            'sku' => "required|string|max:100|unique:products,sku,{$id}",
            'category_id' => 'required|integer',
            'brand_id' => 'nullable|integer',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $validated['is_popular'] = $request->input('is_popular') ? 1 : 0;
        $validated['is_featured'] = $request->input('is_featured') ? 1 : 0;
        $validated['is_promo'] = $request->input('is_promo') ? 1 : 0;

        // Image upload handling
        $file = $request->file('image');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts, true)) {
                $targetDir = dirname(__DIR__, 3) . '/public/assets/images/products';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                $filename = 'prod_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
                    $validated['main_image'] = 'products/' . $filename;
                }
            }
        }

        Product::update($id, $validated);

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Produit mis à jour avec succès !',
                'redirect' => route('admin.products')
            ]);
        }

        $this->success("Le produit « {$validated['name']} » a été mis à jour avec succès !");
        return $this->redirect(route('admin.products'));
    }

    public function destroy(Request $request, int|string $id): Response
    {
        $id = (int) $id;
        Product::delete($id);

        return $this->json([
            'success' => true,
            'message' => 'Produit supprimé avec succès.'
        ]);
    }
}
