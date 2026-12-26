<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User extends Model
{
    protected static string $table = 'users';

    public static function createWithPassword(array $data): int
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        return self::create($data);
    }

    public static function verifyCredentials(string $email, string $password): ?array
    {
        $user = self::findBy('email', $email);
        if ($user && password_verify($password, $user['password']) && $user['status'] === 'active') {
            return $user;
        }
        return null;
    }
}
