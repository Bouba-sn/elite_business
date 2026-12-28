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

    public static function getSecondaryImage(int $productId): ?string
    {
        $path = Database::value(
            'SELECT path FROM product_images WHERE product_id = :pid AND is_main = 0 ORDER BY display_order ASC, id ASC LIMIT 1',
            ['pid' => $productId]
        );
        return is_string($path) && $path !== '' ? $path : null;
    }

    public static function syncGalleryImages(
        int $productId,
        string $mainImage,
        ?string $secondImage,
        string $altText,
        bool $removeSecond = false
    ): void {
        // 1. Sync main image (slot 1)
        $mainRow = Database::fetch(
            'SELECT id FROM product_images WHERE product_id = :pid AND is_main = 1 ORDER BY id ASC LIMIT 1',
            ['pid' => $productId]
        );
        if ($mainRow) {
            Database::update('product_images', [
                'path' => $mainImage,
                'alt_text' => $altText,
                'display_order' => 1,
            ], 'id = :id', ['id' => (int) $mainRow['id']]);
        } else {
            Database::insert('product_images', [
                'product_id' => $productId,
                'path' => $mainImage,
                'alt_text' => $altText,
                'display_order' => 1,
                'is_main' => 1,
            ]);
        }

        // 2. Sync optional secondary image (slot 2)
        if ($removeSecond && $secondImage === null) {
            Database::delete('product_images', 'product_id = :pid AND is_main = 0', ['pid' => $productId]);
            return;
        }

        if ($secondImage !== null) {
            $secondRow = Database::fetch(
                'SELECT id FROM product_images WHERE product_id = :pid AND is_main = 0 ORDER BY display_order ASC, id ASC LIMIT 1',
                ['pid' => $productId]
            );
            if ($secondRow) {
                Database::update('product_images', [
                    'path' => $secondImage,
                    'alt_text' => $altText . ' — Vue 2',
                    'display_order' => 2,
                ], 'id = :id', ['id' => (int) $secondRow['id']]);
            } else {
                Database::insert('product_images', [
                    'product_id' => $productId,
                    'path' => $secondImage,
                    'alt_text' => $altText . ' — Vue 2',
                    'display_order' => 2,
                    'is_main' => 0,
                ]);
            }
        }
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
