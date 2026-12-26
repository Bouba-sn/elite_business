<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Category extends Model
{
    protected static string $table = 'categories';

    public static function getNavTree(): array
    {
        return Database::fetchAll(
            "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.status = 'published') as products_count
             FROM categories c
             WHERE c.is_active = 1
             ORDER BY c.display_order ASC, c.name ASC"
        );
    }
}
