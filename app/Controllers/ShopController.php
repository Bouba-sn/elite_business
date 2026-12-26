<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Models\Product;

class ShopController extends Controller
{
    public function category(Request $request, string $slug): Response
    {
        return $this->index($request, $slug);
    }

    public function index(Request $request, ?string $slug = null): Response
    {
        $categorySlug = $slug ?? $request->query('category');
        $brandSlug = $request->query('brand');
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'newest');
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        $conditions = ["p.status = 'published'"];
        $params = [];

        if (!empty($search)) {
            $conditions[] = "(p.name LIKE :search1 OR p.short_description LIKE :search2 OR p.sku LIKE :search3)";
            $params['search1'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
            $params['search3'] = "%{$search}%";
        }

        $selectedCategory = null;
        if (!empty($categorySlug)) {
            $cat = Category::findBy('slug', $categorySlug);
            if ($cat) {
                $conditions[] = "p.category_id = :cat_id";
                $params['cat_id'] = $cat['id'];
                $selectedCategory = $cat;
            }
        }

        if (!empty($brandSlug)) {
            $brand = Database::fetch("SELECT id FROM brands WHERE slug = :bslug", ['bslug' => $brandSlug]);
            if ($brand) {
                $conditions[] = "p.brand_id = :brand_id";
                $params['brand_id'] = $brand['id'];
            }
        }

        if (is_numeric($minPrice)) {
            $conditions[] = "COALESCE(p.sale_price, p.price) >= :min_p";
            $params['min_p'] = (float) $minPrice;
        }

        if (is_numeric($maxPrice)) {
            $conditions[] = "COALESCE(p.sale_price, p.price) <= :max_p";
            $params['max_p'] = (float) $maxPrice;
        }

        $orderBy = match ($sort) {
            'price_asc' => 'COALESCE(p.sale_price, p.price) ASC',
            'price_desc' => 'COALESCE(p.sale_price, p.price) DESC',
            'popular' => 'p.sales_count DESC',
            default => 'p.id DESC',
        };

        $whereClause = implode(' AND ', $conditions);

        $totalCount = (int) Database::value(
            "SELECT COUNT(*) FROM products p WHERE {$whereClause}",
            $params
        );

        $products = Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE {$whereClause}
             ORDER BY {$orderBy}
             LIMIT {$perPage} OFFSET {$offset}",
            $params
        );

        $categories = Category::getNavTree();
        $brands = Database::fetchAll("SELECT * FROM brands WHERE is_active = 1 ORDER BY name ASC");
        $totalPages = (int) ceil($totalCount / $perPage);
        $allProductsCount = (int) Database::value("SELECT COUNT(*) FROM products WHERE status = 'published'");

        $pageTitle = $selectedCategory 
            ? "{$selectedCategory['name']} | Elite Business Dakar" 
            : 'Catégories & Produits | Elite Business Dakar';

        $pageDescription = $selectedCategory
            ? "Découvrez tous nos produits dans la catégorie {$selectedCategory['name']} disponibles en stock à Dakar chez Elite Business."
            : 'Découvrez tous nos ordinateurs portables, PC gaming, écrans et accessoires informatiques en stock à Dakar.';

        return $this->view('shop/index', [
            'metaTitle' => $pageTitle,
            'metaDescription' => $pageDescription,
            'products' => $products,
            'totalCount' => $totalCount,
            'allProductsCount' => $allProductsCount,
            'categories' => $categories,
            'brands' => $brands,
            'selectedCategory' => $selectedCategory,
            'currentCategory' => $categorySlug,
            'currentBrand' => $brandSlug,
            'currentSearch' => $search,
            'currentSort' => $sort,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice
        ]);
    }

    public function show(Request $request, string $slug): Response
    {
        $product = Product::findWithDetails($slug);
        if (!$product || $product['status'] !== 'published') {
            $this->abort(404, 'Produit introuvable ou actuellement indisponible.');
        }

        // Increment views
        Database::query("UPDATE products SET views_count = views_count + 1 WHERE id = :id", ['id' => $product['id']]);

        $relatedProducts = Product::getRelated((int) $product['category_id'], (int) $product['id'], 4);

        return $this->view('shop/show', [
            'metaTitle' => "{$product['name']} | Elite Business",
            'metaDescription' => mb_substr(strip_tags((string) $product['short_description']), 0, 160),
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }

    public function liveSearch(Request $request): Response
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return $this->json(['products' => [], 'categories' => []]);
        }

        $products = Database::fetchAll(
            "SELECT id, name, slug, price, sale_price, main_image
             FROM products
             WHERE status = 'published' AND (name LIKE :q1 OR sku LIKE :q2)
             ORDER BY is_popular DESC, id DESC LIMIT 6",
            ['q1' => "%{$q}%", 'q2' => "%{$q}%"]
        );

        $categories = Database::fetchAll(
            "SELECT id, name, slug FROM categories WHERE is_active = 1 AND name LIKE :q LIMIT 3",
            ['q' => "%{$q}%"]
        );

        return $this->json([
            'products' => array_map(function ($p) {
                $p['price_formatted'] = format_price($p['sale_price'] ?? $p['price']);
                $p['url'] = route('product.show', ['slug' => $p['slug']]);
                $p['image_url'] = asset('images/' . $p['main_image']);
                return $p;
            }, $products),
            'categories' => array_map(function ($c) {
                $c['url'] = route('shop', ['category' => $c['slug']]);
                return $c;
            }, $categories)
        ]);
    }
}
