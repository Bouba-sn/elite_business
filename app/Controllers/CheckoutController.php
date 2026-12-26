<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\Request;
use App\Core\Response;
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
                'payment_status' => $validated['payment_method'] === 'cod' ? 'pending' : 'pending'
            ]);

            // Copy items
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

                // Decrement product stock
                Database::query(
                    "UPDATE products SET stock = GREATEST(0, stock - :qty1), sales_count = sales_count + :qty2 WHERE id = :id",
                    ['qty1' => $item['quantity'], 'qty2' => $item['quantity'], 'id' => $item['product_id']]
                );
            }

            // Empty cart
            Database::delete('cart_items', 'cart_id = :cid', ['cid' => $cart['id']]);
            Database::update('carts', ['coupon_code' => null], 'id = :id', ['id' => $cart['id']]);

            // Record transaction
            $txId = 'TXN-' . strtoupper(bin2hex(random_bytes(6)));
            Database::insert('payments', [
                'order_id' => $orderId,
                'transaction_id' => $txId,
                'amount' => $total,
                'method' => $validated['payment_method'],
                'status' => $validated['payment_method'] === 'cod' ? 'pending' : 'paid'
            ]);

            return $orderId;
        });

        $order = Order::findWithItems($orderId);

        // Optional confirmation email
        try {
            $mailer = new Mailer();
            $subject = "Confirmation de votre commande {$order['order_number']} - Elite Business";
            $html = "<h2>Merci pour votre commande, {$order['customer_firstname']} !</h2>
                     <p>Votre commande <strong>{$order['order_number']}</strong> a bien été enregistrée.</p>
                     <p>Montant total : <strong>" . format_price($order['total']) . "</strong></p>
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
        $orderNumber = $request->query('order');
        $order = Order::findWithItems($orderNumber);

        if (!$order) {
            return $this->redirect(route('home'));
        }

        return $this->view('checkout/success', [
            'metaTitle' => "Commande {$order['order_number']} Confirmée | Elite Business",
            'order' => $order
        ]);
    }
}
