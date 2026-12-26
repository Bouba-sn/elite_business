<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Session;

class Cart extends Model
{
    protected static string $table = 'carts';

    public static function getOrCreate(): array
    {
        $userId = Auth::id();
        $sessionId = Session::id();

        if ($userId) {
            $cart = Database::fetch("SELECT * FROM carts WHERE user_id = :uid LIMIT 1", ['uid' => $userId]);
            if (!$cart) {
                $id = Database::insert('carts', [
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                ]);
                $cart = self::find($id);
            }
            return $cart;
        }

        $cart = Database::fetch("SELECT * FROM carts WHERE session_id = :sid AND user_id IS NULL LIMIT 1", ['sid' => $sessionId]);
        if (!$cart) {
            $id = Database::insert('carts', [
                'session_id' => $sessionId,
            ]);
            $cart = self::find($id);
        }
        return $cart;
    }

    public static function getItems(int $cartId): array
    {
        return Database::fetchAll(
            "SELECT ci.*, p.name as product_name, p.slug as product_slug, p.main_image, p.stock as max_stock,
                    pv.name as variant_name, pv.stock as variant_stock
             FROM cart_items ci
             JOIN products p ON p.id = ci.product_id
             LEFT JOIN product_variants pv ON pv.id = ci.variant_id
             WHERE ci.cart_id = :cid
             ORDER BY ci.id DESC",
            ['cid' => $cartId]
        );
    }

    public static function getSummary(int $cartId): array
    {
        $items = self::getItems($cartId);
        $subtotal = 0.0;
        $totalItems = 0;

        foreach ($items as $item) {
            $subtotal += (float) $item['price'] * (int) $item['quantity'];
            $totalItems += (int) $item['quantity'];
        }

        $cart = self::find($cartId);
        $discount = 0.0;

        if (!empty($cart['coupon_code'])) {
            $coupon = Database::fetch(
                "SELECT * FROM coupons WHERE code = :code AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) LIMIT 1",
                ['code' => $cart['coupon_code']]
            );
            if ($coupon) {
                if ($coupon['type'] === 'percentage') {
                    $discount = ($subtotal * (float) $coupon['value']) / 100;
                } else {
                    $discount = (float) $coupon['value'];
                }
            }
        }

        $total = max(0.0, $subtotal - $discount);

        return [
            'items' => $items,
            'count' => $totalItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'coupon_code' => $cart['coupon_code'] ?? null,
            'total' => $total
        ];
    }
}
