<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\ValidationException;
use App\Core\Validator;
use App\Models\Product;

class ProductController extends Controller
{
    private const FIELD_LABELS = [
        'name' => 'Nom du produit',
        'sku' => 'Référence SKU',
        'category_id' => 'Catégorie',
        'brand_id' => 'Marque',
        'price' => 'Prix standard',
        'sale_price' => 'Prix promotionnel',
        'stock' => 'Quantité en stock',
        'short_description' => 'Description courte',
        'description' => 'Description complète',
    ];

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
        $payload = self::normalizePayload($request->all(), true);

        $v = Validator::make($payload, [
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'category_id' => 'required|integer|exists:categories,id',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
        ], self::FIELD_LABELS);
        if ($v->fails()) {
            throw new ValidationException($v->errors());
        }
        $validated = $v->validated();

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

        // Secure MIME-verified image uploads (up to 2 photos, max 8 MB each)
        $uploadDir = self::resolveProductImageDir();
        $uploadedMain = FileUpload::storeImage(
            $request->file('image'),
            $uploadDir,
            'products',
            'prod',
            8388608,
            'image'
        );
        $uploadedSecond = FileUpload::storeImage(
            $request->file('image_2'),
            $uploadDir,
            'products',
            'prod2',
            8388608,
            'image_2'
        );
        $validated['main_image'] = $uploadedMain ?? 'products/sneakers-3d.png';

        $id = Product::create($validated);
        Product::syncGalleryImages($id, $validated['main_image'], $uploadedSecond, $validated['name']);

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
            'secondImage' => Product::getSecondaryImage($id),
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

        $payload = self::normalizePayload($request->all(), false);
        $v = Validator::make($payload, [
            'name' => 'required|string|max:255',
            'sku' => "required|string|max:100|unique:products,sku,{$id}",
            'category_id' => 'required|integer|exists:categories,id',
            'brand_id' => 'nullable|integer|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
        ], self::FIELD_LABELS);
        if ($v->fails()) {
            throw new ValidationException($v->errors());
        }
        $validated = $v->validated();

        $validated['is_popular'] = $request->input('is_popular') ? 1 : 0;
        $validated['is_featured'] = $request->input('is_featured') ? 1 : 0;
        $validated['is_promo'] = $request->input('is_promo') ? 1 : 0;

        // Secure MIME-verified image uploads (up to 2 photos, max 8 MB each)
        $uploadDir = self::resolveProductImageDir();
        $uploadedMain = FileUpload::storeImage(
            $request->file('image'),
            $uploadDir,
            'products',
            'prod',
            8388608,
            'image'
        );
        if ($uploadedMain !== null) {
            $validated['main_image'] = $uploadedMain;
        }

        $uploadedSecond = FileUpload::storeImage(
            $request->file('image_2'),
            $uploadDir,
            'products',
            'prod2',
            8388608,
            'image_2'
        );
        $removeSecond = (bool) $request->input('remove_image_2');

        Product::update($id, $validated);
        $finalMain = $validated['main_image'] ?? (string) ($product['main_image'] ?? 'products/sneakers-3d.png');
        Product::syncGalleryImages($id, $finalMain, $uploadedSecond, $validated['name'], $removeSecond);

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

    /**
     * Cleans human-entered numeric strings (spaces, NBSP, FCFA suffix, comma decimals)
     * and generates a guaranteed-unique SKU when left empty on product creation.
     */
    public static function normalizePayload(array $payload, bool $autoGenerateSku = false): array
    {
        $clean = $payload;

        foreach (['price', 'sale_price'] as $numField) {
            if (isset($clean[$numField]) && is_string($clean[$numField])) {
                $val = preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', $clean[$numField]) ?? $clean[$numField];
                $val = preg_replace('/(fcfa|cfa)$/i', '', $val) ?? $val;
                $val = str_replace(',', '.', $val);
                $clean[$numField] = $val;
            }
        }

        if (isset($clean['stock']) && is_string($clean['stock'])) {
            $clean['stock'] = preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', $clean['stock']) ?? $clean['stock'];
        }

        if ($autoGenerateSku && trim((string) ($clean['sku'] ?? '')) === '') {
            $name = (string) ($clean['name'] ?? 'PROD');
            $prefix = strtoupper(substr((string) preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 3)) ?: 'EB';
            $candidate = $prefix . '-' . random_int(1000, 9999);
            $attempts = 0;
            while ($attempts < 10 && (int) Database::value('SELECT COUNT(*) FROM products WHERE sku = :sku', ['sku' => $candidate]) > 0) {
                $candidate = $prefix . '-' . random_int(10000, 99999);
                $attempts++;
            }
            $clean['sku'] = $candidate;
        }

        return $clean;
    }

    /**
     * Resolves product images directory on both Laragon (public/assets/images/products)
     * and flattened shared hosting (htdocs/assets/images/products).
     */
    private static function resolveProductImageDir(): string
    {
        $root = dirname(__DIR__, 3);
        if (is_dir($root . '/public/assets/images') && is_file($root . '/public/index.php')) {
            return $root . '/public/assets/images/products';
        }
        return $root . '/assets/images/products';
    }
}
