<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class CategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = Database::fetchAll(
            "SELECT c.*, 
                    (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) as products_count
             FROM categories c
             ORDER BY c.display_order ASC, c.id DESC"
        );

        return $this->view('admin/categories/index', [
            'metaTitle' => 'Gestion des Catégories | Elite Business Admin',
            'categories' => $categories
        ], 'layouts/admin');
    }

    public function store(Request $request): Response
    {
        $name = trim((string) $request->input('name', ''));
        if (empty($name)) {
            $this->error('Le nom de la catégorie est obligatoire.');
            return $this->back();
        }

        $slug = trim((string) $request->input('slug', ''));
        if (empty($slug)) {
            $slug = slugify($name);
        } else {
            $slug = slugify($slug);
        }

        // Check unique slug
        $exists = Database::fetch("SELECT id FROM categories WHERE slug = :s", ['s' => $slug]);
        if ($exists) {
            $slug .= '-' . time();
        }

        $description = trim((string) $request->input('description', ''));
        $displayOrder = (int) $request->input('display_order', 0);
        $isActive = $request->input('is_active') ? 1 : 0;

        Database::insert('categories', [
            'name' => $name,
            'slug' => $slug,
            'description' => $description ?: null,
            'display_order' => $displayOrder,
            'is_active' => $isActive
        ]);

        $this->success("La catégorie « {$name} » a été ajoutée avec succès !");
        return $this->redirect(route('admin.categories'));
    }

    public function update(Request $request, string|int $id): Response
    {
        $category = Database::fetch("SELECT * FROM categories WHERE id = :id", ['id' => $id]);
        if (!$category) {
            $this->abort(404, 'Catégorie introuvable.');
        }

        $name = trim((string) $request->input('name', ''));
        if (empty($name)) {
            $this->error('Le nom de la catégorie ne peut pas être vide.');
            return $this->back();
        }

        $slug = trim((string) $request->input('slug', ''));
        $slug = !empty($slug) ? slugify($slug) : slugify($name);

        // Check if slug taken by another category
        $exists = Database::fetch("SELECT id FROM categories WHERE slug = :s AND id != :id", ['s' => $slug, 'id' => $id]);
        if ($exists) {
            $slug .= '-' . time();
        }

        $description = trim((string) $request->input('description', ''));
        $displayOrder = (int) $request->input('display_order', $category['display_order']);
        $isActive = $request->input('is_active') ? 1 : 0;

        Database::query(
            "UPDATE categories SET name = :name, slug = :slug, description = :desc, display_order = :ord, is_active = :act WHERE id = :id",
            [
                'name' => $name,
                'slug' => $slug,
                'desc' => $description ?: null,
                'ord' => $displayOrder,
                'act' => $isActive,
                'id' => $id
            ]
        );

        $this->success("La catégorie « {$name} » a été mise à jour avec succès !");
        return $this->redirect(route('admin.categories'));
    }

    public function destroy(Request $request, string|int $id): Response
    {
        $category = Database::fetch("SELECT * FROM categories WHERE id = :id", ['id' => $id]);
        if (!$category) {
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => 'Catégorie introuvable.'], 404);
            }
            $this->error('Catégorie introuvable.');
            return $this->back();
        }

        // Unlink products or prevent deletion
        $productsCount = (int) Database::value("SELECT COUNT(*) FROM products WHERE category_id = :id", ['id' => $id]);
        if ($productsCount > 0) {
            // Set category_id to NULL on products to keep data safe
            Database::query("UPDATE products SET category_id = NULL WHERE category_id = :id", ['id' => $id]);
        }

        Database::delete('categories', 'id = :id', ['id' => $id]);

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => "La catégorie « {$category['name']} » a été supprimée."
            ]);
        }

        $this->success("La catégorie « {$category['name']} » a été supprimée.");
        return $this->redirect(route('admin.categories'));
    }
}
