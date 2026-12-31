<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\FileUpload;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\ValidationException;
use App\Core\Validator;
use App\Models\Order;

class CustomController extends Controller
{
    public function index(Request $request): Response
    {
        $designs = Database::fetchAll(
            "SELECT * FROM custom_designs ORDER BY display_order ASC, id DESC"
        );

        $requests = Database::fetchAll(
            "SELECT * FROM custom_requests ORDER BY id DESC"
        );

        $pendingRequestsCount = (int) Database::value(
            "SELECT COUNT(*) FROM custom_requests WHERE status = 'new'"
        );

        return $this->view('admin/custom/index', [
            'metaTitle' => 'Designs de Customisation & Demandes Clients | Elite Business Admin',
            'designs' => $designs,
            'requests' => $requests,
            'pendingRequestsCount' => $pendingRequestsCount
        ], 'layouts/admin');
    }

    public function createRecord(Request $request): Response
    {
        $designs = Database::fetchAll(
            "SELECT id, title, price, image FROM custom_designs WHERE is_active = 1 ORDER BY display_order ASC, id DESC"
        );

        $recentRecords = Database::fetchAll(
            "SELECT * FROM custom_requests ORDER BY id DESC LIMIT 10"
        );

        $lastReceipt = Session::pull('_last_custom_receipt');

        return $this->view('admin/custom/create', [
            'metaTitle' => 'Enregistrer une Customisation | Élite Business Admin',
            'designs' => $designs,
            'recentRecords' => $recentRecords,
            'lastReceipt' => $lastReceipt,
        ], 'layouts/admin');
    }

    public function storeRecord(Request $request): Response
    {
        $raw = $request->all();
        $raw['amount'] = self::normalizeAmount((string) ($raw['amount'] ?? ''));

        $v = Validator::make($raw, [
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'computer_type' => 'required|string|max:50',
            'usage_type' => 'required|string|max:50',
            'device_model' => 'nullable|string|max:80',
            'design_id' => 'nullable|integer',
            'custom_design_title' => 'nullable|string|max:100',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:wave,orange_money,cash',
            'payment_status' => 'required|in:paid,pending',
            'notes' => 'nullable|string|max:1000',
        ], [
            'customer_name' => 'Nom du client',
            'phone' => 'Téléphone WhatsApp',
            'computer_type' => 'Type d\'appareil',
            'usage_type' => 'Zone à customiser',
            'device_model' => 'Modèle / taille de l\'appareil',
            'amount' => 'Montant (FCFA)',
            'payment_method' => 'Mode de règlement',
            'payment_status' => 'Statut du règlement',
        ]);

        if ($v->fails()) {
            throw new ValidationException($v->errors());
        }
        $validated = $v->validated();

        $phoneDigits = preg_replace('/\D/', '', (string) $validated['phone']) ?? '';
        if (strlen($phoneDigits) < 9) {
            throw new ValidationException([
                'phone' => 'Veuillez renseigner un numéro WhatsApp valide (au moins 9 chiffres, ex : 77 473 14 93).',
            ]);
        }

        $designTitle = trim((string) ($validated['custom_design_title'] ?? ''));
        if (!empty($validated['design_id'])) {
            $designRow = Database::fetch(
                'SELECT id, title, price FROM custom_designs WHERE id = :id LIMIT 1',
                ['id' => (int) $validated['design_id']]
            );
            if ($designRow) {
                $designTitle = (string) $designRow['title'];
            }
        }
        if ($designTitle === '') {
            $designTitle = 'Création sur-mesure';
        }

        $amount = (float) $validated['amount'];
        $paymentMethod = (string) $validated['payment_method'];
        $isPaid = $validated['payment_status'] === 'paid';
        $deviceModel = trim((string) ($validated['device_model'] ?? ''));
        $extraNotes = trim((string) ($validated['notes'] ?? ''));

        $methodLabel = match ($paymentMethod) {
            'wave' => 'Wave Mobile Money',
            'orange_money' => 'Orange Money',
            default => 'Espèces',
        };

        $customerName = trim((string) $validated['customer_name']);
        $nameParts = explode(' ', $customerName, 2);
        $firstname = mb_substr($nameParts[0], 0, 50);
        $lastname = mb_substr($nameParts[1] ?? '', 0, 50);

        $storageLabel = mb_substr($designTitle, 0, 50);
        $noteSegments = ["Design : {$designTitle}"];
        if ($deviceModel !== '') {
            $noteSegments[] = "Appareil : {$deviceModel}";
        }
        $noteSegments[] = $isPaid
            ? "Encaissé par {$methodLabel} (" . format_price($amount) . ')'
            : 'En attente de règlement (' . format_price($amount) . ')';
        if ($extraNotes !== '') {
            $noteSegments[] = $extraNotes;
        }

        $orderId = null;
        $orderNumber = null;

        Database::transaction(function () use (
            &$orderId,
            &$orderNumber,
            $validated,
            $customerName,
            $firstname,
            $lastname,
            $designTitle,
            $deviceModel,
            $amount,
            $paymentMethod,
            $isPaid,
            $storageLabel,
            $noteSegments
        ): void {
            if ($isPaid && $amount > 0) {
                $orderNumber = 'EB-VNT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
                $itemLabel = "Customisation : {$designTitle} ({$validated['computer_type']})";
                if ($deviceModel !== '') {
                    $itemLabel .= " - {$deviceModel}";
                }

                $orderId = Database::insert('orders', [
                    'order_number' => $orderNumber,
                    'user_id' => null,
                    'customer_firstname' => $firstname,
                    'customer_lastname' => $lastname,
                    'customer_email' => 'atelier@elitebusiness.sn',
                    'customer_phone' => mb_substr((string) $validated['phone'], 0, 30),
                    'shipping_zone_id' => null,
                    'shipping_address' => 'Atelier Customisation Élite Business (Boutique)',
                    'shipping_city' => 'Dakar',
                    'shipping_notes' => implode(' | ', $noteSegments),
                    'subtotal' => $amount,
                    'shipping_cost' => 0.00,
                    'discount_amount' => 0.00,
                    'coupon_code' => null,
                    'total' => $amount,
                    'status' => 'delivered',
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'paid',
                ]);

                Database::insert('order_items', [
                    'order_id' => $orderId,
                    'product_id' => null,
                    'product_name' => mb_substr($itemLabel, 0, 255),
                    'product_sku' => 'CUSTOM-' . date('Ymd'),
                    'variant_name' => mb_substr((string) $validated['usage_type'], 0, 100),
                    'unit_price' => $amount,
                    'quantity' => 1,
                    'total_price' => $amount,
                ]);

                Database::insert('payments', [
                    'order_id' => $orderId,
                    'transaction_id' => 'CST-' . strtoupper(bin2hex(random_bytes(5))),
                    'amount' => $amount,
                    'method' => $paymentMethod,
                    'status' => 'paid',
                    'raw_response' => json_encode(['channel' => 'custom_workshop', 'design' => $designTitle]),
                ]);

                $noteSegments[] = "Reçu : {$orderNumber}";
            }

            Database::insert('custom_requests', [
                'name' => mb_substr($customerName, 0, 100),
                'email' => 'atelier@elitebusiness.sn',
                'phone' => mb_substr((string) $validated['phone'], 0, 30),
                'computer_type' => mb_substr((string) $validated['computer_type'], 0, 50),
                'budget' => mb_substr(format_price($amount), 0, 50),
                'usage_type' => mb_substr((string) $validated['usage_type'], 0, 50),
                'ram' => null,
                'storage' => $storageLabel,
                'gpu' => null,
                'cpu' => $deviceModel !== '' ? mb_substr($deviceModel, 0, 50) : null,
                'notes' => implode(' | ', $noteSegments),
                'status' => $isPaid ? 'closed' : 'quoted',
            ]);
        });

        if ($orderId !== null) {
            $order = Order::findWithItems($orderId);
            if ($order) {
                Session::put('_last_custom_receipt', [
                    'order_id' => $order['id'],
                    'order_number' => $order['order_number'],
                    'customer_name' => $customerName,
                    'customer_phone' => (string) $validated['phone'],
                    'design_title' => $designTitle,
                    'total_formatted' => format_price($amount),
                    'payment_label' => $methodLabel,
                    'whatsapp_url' => Order::whatsappReceiptUrl($order),
                ]);
            }
            $this->success("Customisation « {$designTitle} » enregistrée et encaissée (" . format_price($amount) . " via {$methodLabel}). Le reçu WhatsApp est prêt !");
        } else {
            $this->success("Customisation « {$designTitle} » enregistrée en suivi atelier (en attente de règlement — " . format_price($amount) . ').');
        }

        return $this->redirect(route('admin.custom.create'));
    }

    /**
     * Normalizes human-entered FCFA amounts (spaces, NBSP, comma decimals, FCFA suffix).
     */
    public static function normalizeAmount(string $raw): string
    {
        $val = preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', $raw) ?? $raw;
        $val = preg_replace('/(fcfa|cfa)$/i', '', $val) ?? $val;
        return str_replace(',', '.', trim($val));
    }

    public function storeDesign(Request $request): Response
    {
        $title = trim((string) $request->input('title', ''));
        if (empty($title)) {
            $this->error('Le titre du design est obligatoire.');
            return $this->back();
        }

        $description = trim((string) $request->input('description', ''));
        $price = (float) $request->input('price', 5000);
        $displayOrder = (int) $request->input('display_order', 0);
        $isActive = $request->input('is_active') ? 1 : 0;

        // Secure MIME-verified image upload (compatible Laragon & InfinityFree)
        $uploadedImg = FileUpload::storeImage(
            $request->file('image'),
            self::resolveCustomImageDir(),
            'custom',
            'skin',
            8388608,
            'image'
        );
        if ($uploadedImg !== null) {
            $imagePath = $uploadedImg;
        } elseif (!empty($request->input('existing_image'))) {
            $imagePath = trim((string) $request->input('existing_image'));
        } else {
            $imagePath = 'custom/skin-marble-gold.jpg';
        }

        Database::insert('custom_designs', [
            'title' => $title,
            'description' => $description ?: null,
            'image' => $imagePath,
            'price' => $price,
            'display_order' => $displayOrder,
            'is_active' => $isActive
        ]);

        $this->success("Le design « {$title} » a été ajouté avec succès !");
        return $this->redirect(route('admin.custom'));
    }

    public function updateDesign(Request $request, string|int $id): Response
    {
        $design = Database::fetch("SELECT * FROM custom_designs WHERE id = :id", ['id' => $id]);
        if (!$design) {
            $this->abort(404, 'Design introuvable.');
        }

        $title = trim((string) $request->input('title', ''));
        if (empty($title)) {
            $this->error('Le titre du design est obligatoire.');
            return $this->back();
        }

        $description = trim((string) $request->input('description', ''));
        $price = (float) $request->input('price', $design['price']);
        $displayOrder = (int) $request->input('display_order', $design['display_order']);
        $isActive = $request->input('is_active') ? 1 : 0;
        $imagePath = $design['image'];

        // Optional new image (MIME-verified, compatible Laragon & InfinityFree)
        $uploadedImg = FileUpload::storeImage(
            $request->file('image'),
            self::resolveCustomImageDir(),
            'custom',
            'skin',
            8388608,
            'image'
        );
        if ($uploadedImg !== null) {
            $imagePath = $uploadedImg;
        }

        Database::query(
            "UPDATE custom_designs SET title = :t, description = :d, image = :img, price = :p, display_order = :ord, is_active = :act WHERE id = :id",
            [
                't' => $title,
                'd' => $description ?: null,
                'img' => $imagePath,
                'p' => $price,
                'ord' => $displayOrder,
                'act' => $isActive,
                'id' => $id
            ]
        );

        $this->success("Le design « {$title} » a été mis à jour !");
        return $this->redirect(route('admin.custom'));
    }

    public function destroyDesign(Request $request, string|int $id): Response
    {
        $design = Database::fetch("SELECT * FROM custom_designs WHERE id = :id", ['id' => $id]);
        if (!$design) {
            $this->error('Design introuvable.');
            return $this->back();
        }

        Database::delete('custom_designs', 'id = :id', ['id' => $id]);

        $this->success("Le design « {$design['title']} » a été supprimé.");
        return $this->redirect(route('admin.custom'));
    }

    public function updateRequestStatus(Request $request, string|int $id): Response
    {
        $status = (string) $request->input('status', 'new');
        $validStatuses = ['new', 'contacted', 'quoted', 'closed'];

        if (!in_array($status, $validStatuses, true)) {
            $this->error('Statut invalide.');
            return $this->back();
        }

        Database::query(
            "UPDATE custom_requests SET status = :s WHERE id = :id",
            ['s' => $status, 'id' => $id]
        );

        if ($request->isAjax()) {
            return $this->json(['success' => true, 'message' => 'Statut mis à jour avec succès.']);
        }

        $this->success('Statut de la demande mis à jour.');
        return $this->redirect(route('admin.custom') . '#requests');
    }

    private static function resolveCustomImageDir(): string
    {
        $root = dirname(__DIR__, 3);
        if (is_dir($root . '/public/assets/images') && is_file($root . '/public/index.php')) {
            return $root . '/public/assets/images/custom';
        }
        return $root . '/assets/images/custom';
    }
}
