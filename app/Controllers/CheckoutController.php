<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\ValidationException;
use App\Models\Cart;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function index(Request $request): Response
    {
        $cart = Cart::getOrCreate();
        $summary = Cart::getSummary((int) $cart['id']);

        if ($summary['count'] === 0) {
            $this->error('Votre panier est vide.');
            return $this->redirect(route('shop'));
        }

        $zones = Database::fetchAll("SELECT * FROM shipping_zones WHERE is_active = 1 ORDER BY fee ASC");
        $user = Auth::user();

        return $this->view('checkout/index', [
            'metaTitle' => 'Paiement Sécurisé | Elite Business',
            'summary' => $summary,
            'zones' => $zones,
            'user' => $user
        ]);
    }

    public function process(Request $request): Response
    {
        $cart = Cart::getOrCreate();
        $summary = Cart::getSummary((int) $cart['id']);

        if ($summary['count'] === 0) {
            return $this->json(['success' => false, 'message' => 'Votre panier est vide.'], 400);
        }

        $validated = $this->validate($request, [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|max:190',
            'phone' => 'required|phone',
            'shipping_zone_id' => 'required|integer',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string',
            'payment_method' => 'in:wave,cod,orange_money,card,cash'
        ]);
        $validated['payment_method'] = $validated['payment_method'] ?? 'wave';

        $zone = Database::fetch(
            "SELECT * FROM shipping_zones WHERE id = :id AND is_active = 1",
            ['id' => $validated['shipping_zone_id']]
        );

        if (!$zone) {
            return $this->json(['success' => false, 'message' => 'Zone de livraison invalide.'], 422);
        }

        $shippingCost = (float) $zone['fee'];
        $subtotal = $summary['subtotal'];
        $discount = $summary['discount'];
        $total = $subtotal - $discount + $shippingCost;

        $orderId = Database::transaction(function () use ($validated, $summary, $subtotal, $shippingCost, $discount, $total, $zone, $cart) {
            // Lock & verify available stock for every item before creating the order
            foreach ($summary['items'] as $item) {
                $row = Database::fetch(
                    'SELECT id, name, stock FROM products WHERE id = :id FOR UPDATE',
                    ['id' => (int) $item['product_id']]
                );
                if (!$row || (int) $row['stock'] < (int) $item['quantity']) {
                    $avail = $row ? (int) $row['stock'] : 0;
                    $name = $row['name'] ?? $item['product_name'];
                    throw new ValidationException([
                        'stock' => "Stock insuffisant pour « {$name} » (disponible : {$avail})."
                    ]);
                }
            }

            $orderNumber = Order::generateOrderNumber();
            $userId = Auth::id();

            $orderId = Database::insert('orders', [
                'order_number' => $orderNumber,
                'user_id' => $userId,
                'customer_firstname' => $validated['firstname'],
                'customer_lastname' => $validated['lastname'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'shipping_zone_id' => $zone['id'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_notes' => $validated['shipping_notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discount,
                'coupon_code' => $summary['coupon_code'] ?? null,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending'
            ]);

            // Copy items & decrement locked stock safely
            foreach ($summary['items'] as $item) {
                Database::insert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_sku' => $item['product_slug'],
                    'variant_name' => $item['variant_name'] ?? null,
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'total_price' => (float) $item['price'] * (int) $item['quantity']
                ]);

                Database::query(
                    "UPDATE products SET stock = stock - :qty1, sales_count = sales_count + :qty2 WHERE id = :id",
                    ['qty1' => (int) $item['quantity'], 'qty2' => (int) $item['quantity'], 'id' => (int) $item['product_id']]
                );
            }

            // Increment coupon usage count if a coupon was applied
            if (!empty($summary['coupon_code'])) {
                Database::query(
                    'UPDATE coupons SET used_count = used_count + 1 WHERE code = :code',
                    ['code' => $summary['coupon_code']]
                );
            }

            // Empty cart
            Database::delete('cart_items', 'cart_id = :cid', ['cid' => $cart['id']]);
            Database::update('carts', ['coupon_code' => null], 'id = :id', ['id' => $cart['id']]);

            // Record pending payment transaction until confirmed by Wave/OM/Admin
            $txId = 'TXN-' . strtoupper(bin2hex(random_bytes(6)));
            Database::insert('payments', [
                'order_id' => $orderId,
                'transaction_id' => $txId,
                'amount' => $total,
                'method' => $validated['payment_method'],
                'status' => 'pending'
            ]);

            return $orderId;
        });

        $order = Order::findWithItems($orderId);

        // Bind order ownership to current session so confirmation page cannot be enumerated (IDOR fix)
        if ($order) {
            $owned = Session::get('_owned_order_numbers', []);
            if (!is_array($owned)) {
                $owned = [];
            }
            $owned[] = (string) $order['order_number'];
            Session::put('_owned_order_numbers', array_values(array_unique(array_slice($owned, -10))));
        }

        // Optional confirmation email (properly HTML-escaped)
        try {
            $mailer = new Mailer();
            $safeFirst = e((string) $order['customer_firstname']);
            $safeOrderNum = e((string) $order['order_number']);
            $safeTotal = e(format_price($order['total']));
            $subject = "Confirmation de votre commande {$order['order_number']} - Elite Business";
            $html = "<h2>Merci pour votre commande, {$safeFirst} !</h2>
                     <p>Votre commande <strong>{$safeOrderNum}</strong> a bien été enregistrée.</p>
                     <p>Montant total : <strong>{$safeTotal}</strong></p>
                     <p>Notre équipe prépare votre colis avec le plus grand soin.</p>";
            $mailer->send($order['customer_email'], $subject, $html, "{$order['customer_firstname']} {$order['customer_lastname']}");
        } catch (\Throwable) {
            // Logged via Mailer
        }

        return $this->json([
            'success' => true,
            'message' => 'Commande passée avec succès !',
            'redirect' => route('checkout.success', ['order' => $order['order_number']])
        ]);
    }

    public function confirmation(Request $request): Response
    {
        $orderNumber = trim((string) $request->query('order', ''));
        $order = $orderNumber !== '' ? Order::findWithItems($orderNumber) : null;

        if (!$order) {
            return $this->redirect(route('home'));
        }

        $ownedOrders = Session::get('_owned_order_numbers', []);
        $isSessionOwner = is_array($ownedOrders) && in_array((string) $order['order_number'], $ownedOrders, true);
        $isUserOwner = Auth::check() && !empty($order['user_id']) && (int) $order['user_id'] === Auth::id();
        $isAdmin = Auth::admin() !== null;

        if (!$isSessionOwner && !$isUserOwner && !$isAdmin) {
            $this->abort(403, 'Accès non autorisé à cette commande.');
        }

        return $this->view('checkout/success', [
            'metaTitle' => "Commande {$order['order_number']} Confirmée | Elite Business",
            'order' => $order
        ]);
    }
}
