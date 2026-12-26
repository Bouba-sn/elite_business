<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $request): Response
    {
        $cart = Cart::getOrCreate();
        $summary = Cart::getSummary((int) $cart['id']);

        return $this->view('cart/index', [
            'metaTitle' => 'Votre Panier | Elite Business',
            'summary' => $summary
        ]);
    }

    public function add(Request $request): Response
    {
        $productId = $request->int('product_id');
        $quantity = max(1, $request->int('quantity', 1));
        $variantId = $request->input('variant_id') ? (int) $request->input('variant_id') : null;

        $product = Product::find($productId);
        if (!$product || $product['status'] !== 'published') {
            return $this->json(['success' => false, 'message' => 'Produit introuvable.'], 404);
        }

        $availableStock = (int) $product['stock'];
        if ($availableStock <= 0) {
            return $this->json(['success' => false, 'message' => 'Ce produit est actuellement en rupture de stock.'], 422);
        }

        $effectivePrice = $product['sale_price'] ?? $product['price'];

        $cart = Cart::getOrCreate();
        $existing = Database::fetch(
            "SELECT id, quantity FROM cart_items WHERE cart_id = :cid AND product_id = :pid AND variant_id <=> :vid LIMIT 1",
            ['cid' => $cart['id'], 'pid' => $productId, 'vid' => $variantId]
        );

        $desiredQty = ($existing ? (int) $existing['quantity'] : 0) + $quantity;
        if ($desiredQty > $availableStock) {
            return $this->json([
                'success' => false,
                'message' => "Stock maximum disponible atteint ({$availableStock} unité(s))."
            ], 422);
        }

        if ($existing) {
            Database::update('cart_items', ['quantity' => $desiredQty], 'id = :id', ['id' => $existing['id']]);
        } else {
            Database::insert('cart_items', [
                'cart_id' => $cart['id'],
                'product_id' => $productId,
                'variant_id' => $variantId,
                'quantity' => $quantity,
                'price' => $effectivePrice
            ]);
        }

        $summary = Cart::getSummary((int) $cart['id']);

        return $this->json([
            'success' => true,
            'message' => "Le produit \"{$product['name']}\" a été ajouté à votre panier.",
            'cart_count' => $summary['count'],
            'cart_total' => format_price($summary['total']),
            'summary' => $summary
        ]);
    }

    public function update(Request $request): Response
    {
        $itemId = $request->int('item_id');
        $quantity = max(1, $request->int('quantity', 1));

        $cart = Cart::getOrCreate();
        $row = Database::fetch(
            'SELECT ci.id, p.stock FROM cart_items ci JOIN products p ON p.id = ci.product_id WHERE ci.id = :id AND ci.cart_id = :cid LIMIT 1',
            ['id' => $itemId, 'cid' => $cart['id']]
        );
        if (!$row) {
            return $this->json(['success' => false, 'message' => 'Article introuvable dans le panier.'], 404);
        }
        if ($quantity > (int) $row['stock']) {
            return $this->json(['success' => false, 'message' => "Stock insuffisant (maximum : {$row['stock']})."], 422);
        }

        Database::update('cart_items', ['quantity' => $quantity], 'id = :id AND cart_id = :cid', [
            'id' => $itemId,
            'cid' => $cart['id']
        ]);

        $summary = Cart::getSummary((int) $cart['id']);

        return $this->json([
            'success' => true,
            'message' => 'Panier mis à jour.',
            'summary' => $summary
        ]);
    }

    public function remove(Request $request): Response
    {
        $itemId = $request->int('item_id');
        $cart = Cart::getOrCreate();

        Database::delete('cart_items', 'id = :id AND cart_id = :cid', [
            'id' => $itemId,
            'cid' => $cart['id']
        ]);

        $summary = Cart::getSummary((int) $cart['id']);

        return $this->json([
            'success' => true,
            'message' => 'Article retiré du panier.',
            'cart_count' => $summary['count'],
            'summary' => $summary
        ]);
    }

    public function applyCoupon(Request $request): Response
    {
        $rateKey = 'coupon:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json(['success' => false, 'message' => "Trop d'essais de codes promo. Réessayez dans {$seconds} secondes."], 429);
        }
        RateLimiter::hit($rateKey, 600);

        $code = trim(strtoupper($request->str('code')));
        $cart = Cart::getOrCreate();

        $coupon = Database::fetch(
            "SELECT * FROM coupons WHERE code = :code AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) AND (max_uses IS NULL OR used_count < max_uses) LIMIT 1",
            ['code' => $code]
        );

        if (!$coupon) {
            return $this->json(['success' => false, 'message' => 'Code promo invalide ou expiré.'], 422);
        }

        $summary = Cart::getSummary((int) $cart['id']);
        if ($coupon['min_order_amount'] && $summary['subtotal'] < (float) $coupon['min_order_amount']) {
            return $this->json([
                'success' => false,
                'message' => 'Ce code nécessite un panier minimum de ' . format_price($coupon['min_order_amount']) . '.'
            ], 422);
        }

        Database::update('carts', ['coupon_code' => $code], 'id = :id', ['id' => $cart['id']]);

        $summary = Cart::getSummary((int) $cart['id']);

        return $this->json([
            'success' => true,
            'message' => "Code promo appliqué avec succès !",
            'summary' => $summary
        ]);
    }
}
