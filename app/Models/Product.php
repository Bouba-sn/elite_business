<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Product extends Model
{
    protected static string $table = 'products';

    public static function getPopular(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'published' AND p.is_popular = 1
             ORDER BY p.sales_count DESC, p.id DESC LIMIT {$limit}"
        );
    }

    public static function getPromo(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'published' AND p.is_promo = 1 AND p.sale_price IS NOT NULL
             ORDER BY p.id DESC LIMIT {$limit}"
        );
    }

    public static function getFeatured(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'published' AND p.is_featured = 1
             ORDER BY p.id DESC LIMIT {$limit}"
        );
    }

    public static function findWithDetails(int|string $idOrSlug): ?array
    {
        $col = is_numeric($idOrSlug) ? 'p.id' : 'p.slug';
        $product = Database::fetch(
            "SELECT p.*, c.name as category_name, c.slug as category_slug, b.name as brand_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE {$col} = :val LIMIT 1",
            ['val' => $idOrSlug]
        );

        if (!$product) {
            return null;
        }

        $product['images'] = Database::fetchAll(
            "SELECT * FROM product_images WHERE product_id = :pid ORDER BY display_order ASC",
            ['pid' => $product['id']]
        );

        $product['variants'] = Database::fetchAll(
            "SELECT * FROM product_variants WHERE product_id = :pid ORDER BY id ASC",
            ['pid' => $product['id']]
        );

        $product['rating_avg'] = (float) (Database::value(
            "SELECT AVG(rating) FROM reviews WHERE product_id = :pid AND is_approved = 1",
            ['pid' => $product['id']]
        ) ?: 5.0);

        $product['reviews_count'] = (int) (Database::value(
            "SELECT COUNT(*) FROM reviews WHERE product_id = :pid AND is_approved = 1",
            ['pid' => $product['id']]
        ) ?: 0);

        return $product;
    }

    public static function getRelated(int $categoryId, int $excludeId, int $limit = 4): array
    {
        return Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = :cat AND p.id != :exc AND p.status = 'published'
             ORDER BY p.sales_count DESC LIMIT {$limit}",
            ['cat' => $categoryId, 'exc' => $excludeId]
        );
    }
}
