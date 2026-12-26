<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    public static function find(int|string $id): ?array
    {
        return Database::fetch(
            "SELECT * FROM `" . static::$table . "` WHERE `" . static::$primaryKey . "` = :id LIMIT 1",
            ['id' => $id]
        );
    }

    public static function findBy(string $column, mixed $value): ?array
    {
        return Database::fetch(
            "SELECT * FROM `" . static::$table . "` WHERE `{$column}` = :val LIMIT 1",
            ['val' => $value]
        );
    }

    public static function all(string $orderBy = 'id DESC'): array
    {
        return Database::fetchAll("SELECT * FROM `" . static::$table . "` ORDER BY {$orderBy}");
    }

    public static function where(string $where, array $params = [], string $orderBy = 'id DESC', ?int $limit = null): array
    {
        $sql = "SELECT * FROM `" . static::$table . "` WHERE {$where} ORDER BY {$orderBy}";
        if ($limit !== null) {
            $sql .= " LIMIT {$limit}";
        }
        return Database::fetchAll($sql, $params);
    }

    public static function count(string $where = '1=1', array $params = []): int
    {
        return (int) Database::value("SELECT COUNT(*) FROM `" . static::$table . "` WHERE {$where}", $params);
    }

    public static function create(array $data): int
    {
        return Database::insert(static::$table, $data);
    }

    public static function update(int|string $id, array $data): int
    {
        return Database::update(
            static::$table,
            $data,
            "`" . static::$primaryKey . "` = :id",
            ['id' => $id]
        );
    }

    public static function delete(int|string $id): int
    {
        return Database::delete(
            static::$table,
            "`" . static::$primaryKey . "` = :id",
            ['id' => $id]
        );
    }
}
