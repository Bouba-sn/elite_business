<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status');
        $type = $request->query('type'); // 'orders', 'sales', or null
        $conditions = ['1=1'];
        $params = [];

        if (!empty($status)) {
            $conditions[] = "status = :st";
            $params['st'] = $status;
        }

        if ($type === 'orders') {
            $conditions[] = "order_number NOT LIKE 'EB-VNT-%'";
        } elseif ($type === 'sales') {
            $conditions[] = "order_number LIKE 'EB-VNT-%'";
        }

        $where = implode(' AND ', $conditions);
        $orders = Database::fetchAll(
            "SELECT * FROM orders WHERE {$where} ORDER BY id DESC",
            $params
        );

        $onlineOrdersCount = (int) Database::value("SELECT COUNT(*) FROM orders WHERE order_number NOT LIKE 'EB-VNT-%'");
        $posSalesCount = (int) Database::value("SELECT COUNT(*) FROM orders WHERE order_number LIKE 'EB-VNT-%'");

        return $this->view('admin/orders/index', [
            'metaTitle' => 'Gestion des Commandes Clients | Elite Business',
            'orders' => $orders,
            'currentStatus' => $status,
            'currentType' => $type,
            'onlineOrdersCount' => $onlineOrdersCount,
            'posSalesCount' => $posSalesCount
        ], 'layouts/admin');
    }

    public function salesIndex(Request $request): Response
    {
        $sales = Database::fetchAll(
            "SELECT * FROM orders WHERE order_number LIKE 'EB-VNT-%' ORDER BY id DESC"
        );

        $totalSalesRevenue = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid'"
        ) ?: 0);

        $todaySalesRevenue = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid' AND DATE(created_at) = CURDATE()"
        ) ?: 0);

        $todaySalesCount = (int) (Database::value(
            "SELECT COUNT(*) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid' AND DATE(created_at) = CURDATE()"
        ) ?: 0);

        return $this->view('admin/sales/index', [
            'metaTitle' => 'Historique des Ventes Directes (Caisse) | Elite Business',
            'sales' => $sales,
            'totalSalesRevenue' => $totalSalesRevenue,
            'todaySalesRevenue' => $todaySalesRevenue,
            'todaySalesCount' => $todaySalesCount
        ], 'layouts/admin');
    }

    public function show(Request $request, int|string $id): Response
    {
        $id = (int) $id;
        $order = Order::findWithItems($id);
        if (!$order) {
            $this->abort(404, 'Commande introuvable.');
        }

        return $this->view('admin/orders/show', [
            'metaTitle' => "Détails {$order['order_number']} | Elite Business",
            'order' => $order
        ], 'layouts/admin');
    }

    public function updateStatus(Request $request, int|string $id): Response
    {
        $id = (int) $id;
        $status = $request->str('status');
        $paymentStatus = $request->str('payment_status');

        $allowedStatuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $allowedPaymentStatuses = ['pending', 'paid', 'failed', 'refunded'];

        $data = [];
        if ($status !== '') {
            if (!in_array($status, $allowedStatuses, true)) {
                return $this->json(['success' => false, 'message' => 'Statut de commande invalide.'], 422);
            }
            $data['status'] = $status;
        }
        if ($paymentStatus !== '') {
            if (!in_array($paymentStatus, $allowedPaymentStatuses, true)) {
                return $this->json(['success' => false, 'message' => 'Statut de paiement invalide.'], 422);
            }
            $data['payment_status'] = $paymentStatus;
        }

        if (!empty($data)) {
            Order::update($id, $data);
        }

        return $this->json([
            'success' => true,
            'message' => 'Statut mis à jour avec succès.'
        ]);
    }

    public function createSale(Request $request): Response
    {
        $products = Database::fetchAll(
            "SELECT p.id, p.name, p.sku, p.price, p.sale_price, p.stock, p.main_image, c.name as category_name, c.slug as category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.name ASC"
        );

        $categories = Database::fetchAll("SELECT id, name, slug FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC");

        $recentSales = Database::fetchAll(
            "SELECT id, order_number, customer_firstname, customer_lastname, customer_phone, total, payment_method, payment_status, created_at
             FROM orders
             WHERE order_number LIKE 'EB-VNT-%'
             ORDER BY id DESC LIMIT 5"
        );

        $todaySalesTotal = (float) (Database::value(
            "SELECT COALESCE(SUM(total), 0) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid' AND DATE(created_at) = CURDATE()"
        ) ?? 0);

        $todaySalesCount = (int) (Database::value(
            "SELECT COUNT(*) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid' AND DATE(created_at) = CURDATE()"
        ) ?? 0);

        $lastReceipt = Session::pull('_last_sale_receipt');

        return $this->view('admin/sales/create', [
            'metaTitle' => 'Enregistrer une Vente (Caisse Boutique) | Élite Business',
            'products' => $products,
            'categories' => $categories,
            'recentSales' => $recentSales,
            'todaySalesTotal' => $todaySalesTotal,
            'todaySalesCount' => $todaySalesCount,
            'lastReceipt' => $lastReceipt
        ], 'layouts/admin');
    }

    public function storeSale(Request $request): Response
    {
        $paymentMethod = $request->str('payment_method');
        if (!in_array($paymentMethod, ['cash', 'wave', 'orange_money'], true)) {
            $paymentMethod = 'cash';
        }

        $phoneRaw = trim((string) $request->input('phone', ''));
        $phoneDigits = preg_replace('/\D/', '', $phoneRaw) ?? '';
        if (strlen($phoneDigits) < 9) {
            $this->error('Veuillez renseigner un numéro de téléphone WhatsApp valide (au moins 9 chiffres) pour envoyer le reçu au client.');
            return Response::redirect(route('admin.sales.create'));
        }
        $phone = $phoneRaw;

        $customerName = trim((string) $request->input('customer_name', ''));
        if (!empty($customerName)) {
            $parts = explode(' ', $customerName, 2);
            $firstname = $parts[0];
            $lastname = $parts[1] ?? '';
        } else {
            $customerType = $request->str('customer_type', 'walkin');
            $firstname = $customerType === 'walkin' ? 'Client' : ($request->str('firstname') ?: 'Client');
            $lastname = $customerType === 'walkin' ? 'Boutique' : ($request->str('lastname') ?: 'Boutique');
        }
        $email = 'caisse@elitebusiness.sn';
        $notes = $request->str('notes');

        // Parse items from JSON or form post
        $itemsData = $request->input('items');
        if (is_string($itemsData)) {
            $items = json_decode($itemsData, true) ?: [];
        } elseif (is_array($itemsData)) {
            $items = $itemsData;
        } else {
            $items = [];
        }

        if (empty($items)) {
            $this->error('Veuillez ajouter au moins un produit à la vente.');
            return Response::redirect(route('admin.sales.create'));
        }

        $subtotal = 0.0;
        $orderLines = [];

        foreach ($items as $item) {
            $pid = (int) ($item['product_id'] ?? 0);
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $product = Database::fetch("SELECT id, name, sku, price, sale_price, stock FROM products WHERE id = :id", ['id' => $pid]);
            if (!$product) {
                continue;
            }
            if ((int) $product['stock'] < $qty) {
                $this->error("Stock insuffisant pour « {$product['name']} » (stock disponible : {$product['stock']}).");
                return Response::redirect(route('admin.sales.create'));
            }

            $unitPrice = isset($item['unit_price']) && is_numeric($item['unit_price']) && (float) $item['unit_price'] >= 0
                ? (float) $item['unit_price']
                : (float) ($product['sale_price'] ?? $product['price']);

            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;

            $orderLines[] = [
                'product_id' => $product['id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'total_price' => $lineTotal
            ];
        }

        if (empty($orderLines)) {
            $this->error('Aucun produit valide sélectionné.');
            return Response::redirect(route('admin.sales.create'));
        }

        $orderId = Database::transaction(function () use ($firstname, $lastname, $phone, $email, $subtotal, $paymentMethod, $notes, $orderLines) {
            $orderNumber = 'EB-VNT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

            $orderId = Database::insert('orders', [
                'order_number' => $orderNumber,
                'user_id' => null,
                'customer_firstname' => $firstname,
                'customer_lastname' => $lastname,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'shipping_zone_id' => null,
                'shipping_address' => 'Vente directe en boutique (Caisse comptoir)',
                'shipping_city' => 'Dakar',
                'shipping_notes' => $notes ?: 'Vente directe enregistrée par l\'administration',
                'subtotal' => $subtotal,
                'shipping_cost' => 0.00,
                'discount_amount' => 0.00,
                'coupon_code' => null,
                'total' => $subtotal,
                'status' => 'delivered',
                'payment_method' => $paymentMethod,
                'payment_status' => 'paid'
            ]);

            foreach ($orderLines as $line) {
                Database::insert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => $line['product_id'],
                    'product_name' => $line['product_name'],
                    'product_sku' => $line['product_sku'],
                    'variant_name' => null,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'total_price' => $line['total_price']
                ]);

                Database::query(
                    "UPDATE products SET stock = GREATEST(0, stock - :qty1), sales_count = sales_count + :qty2 WHERE id = :id",
                    ['qty1' => $line['quantity'], 'qty2' => $line['quantity'], 'id' => $line['product_id']]
                );
            }

            Database::insert('payments', [
                'order_id' => $orderId,
                'transaction_id' => 'POS-' . strtoupper(bin2hex(random_bytes(5))),
                'amount' => $subtotal,
                'method' => $paymentMethod,
                'status' => 'paid',
                'raw_response' => json_encode(['channel' => 'pos', 'registered_by' => 'admin'])
            ]);

            return $orderId;
        });

        $methodLabel = match ($paymentMethod) {
            'wave' => 'Wave Mobile Money',
            'orange_money' => 'Orange Money',
            default => 'Espèces'
        };

        $order = Order::findWithItems($orderId);
        if ($order) {
            Session::put('_last_sale_receipt', [
                'order_id' => $order['id'],
                'order_number' => $order['order_number'],
                'customer_name' => trim($order['customer_firstname'] . ' ' . $order['customer_lastname']),
                'customer_phone' => $order['customer_phone'],
                'total_formatted' => format_price((float) $order['total']),
                'payment_label' => $methodLabel,
                'whatsapp_url' => Order::whatsappReceiptUrl($order),
            ]);
        }

        $this->success("Vente enregistrée avec succès ! Montant : " . format_price($subtotal) . " réglé par " . $methodLabel . ". Le reçu WhatsApp est prêt.");
        return Response::redirect(route('admin.sales.create'));
    }
}
