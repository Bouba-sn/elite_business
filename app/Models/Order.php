<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Order extends Model
{
    protected static string $table = 'orders';

    public static function generateOrderNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        return "EB-{$year}-{$random}";
    }

    public static function findWithItems(int|string $idOrNumber): ?array
    {
        $col = is_numeric($idOrNumber) ? 'id' : 'order_number';
        $order = Database::fetch(
            "SELECT * FROM orders WHERE {$col} = :val LIMIT 1",
            ['val' => $idOrNumber]
        );

        if (!$order) {
            return null;
        }

        $order['items'] = Database::fetchAll(
            "SELECT * FROM order_items WHERE order_id = :oid",
            ['oid' => $order['id']]
        );

        return $order;
    }

    /**
     * Builds a WhatsApp link containing the formatted sales receipt and thank-you message.
     */
    public static function whatsappReceiptUrl(array $order): string
    {
        $rawPhone = (string) ($order['customer_phone'] ?? '');
        $digits = preg_replace('/\D/', '', $rawPhone) ?? '';
        if (strlen($digits) === 9 && in_array($digits[0], ['7', '3'], true)) {
            $digits = '221' . $digits;
        }
        // Treat legacy placeholder numbers as empty so WhatsApp lets the user pick a contact
        if ($digits === '' || $digits === '221770000000' || $digits === '770000000') {
            $digits = '';
        }

        $methodLabel = match ($order['payment_method'] ?? 'cash') {
            'wave' => 'Wave Mobile Money',
            'orange_money' => 'Orange Money',
            'cash' => 'Espèces (Caisse)',
            'cod' => 'Paiement à la livraison',
            'card' => 'Carte Bancaire',
            default => strtoupper((string) ($order['payment_method'] ?? 'Espèces')),
        };

        $customerName = trim(($order['customer_firstname'] ?? '') . ' ' . ($order['customer_lastname'] ?? ''));
        $dateStr = !empty($order['created_at']) ? date('d/m/Y à H:i', strtotime((string) $order['created_at'])) : date('d/m/Y à H:i');

        $lines = [
            '*ÉLITE BUSINESS — REÇU D\'ACHAT*',
            '────────────────────────',
            'Réf. : *' . ($order['order_number'] ?? '') . '*',
            'Date : ' . $dateStr,
            'Client : ' . ($customerName !== '' ? $customerName : 'Client'),
            '',
            '*Articles achetés :*',
        ];

        $items = $order['items'] ?? [];
        if (empty($items) && !empty($order['id'])) {
            $items = Database::fetchAll('SELECT * FROM order_items WHERE order_id = :oid', ['oid' => $order['id']]);
        }

        foreach ($items as $item) {
            $qty = (int) ($item['quantity'] ?? 1);
            $name = (string) ($item['product_name'] ?? 'Article');
            $lineTotal = format_price((float) ($item['total_price'] ?? 0));
            $lines[] = "• {$qty}x {$name} — {$lineTotal}";
        }

        $lines[] = '';
        $lines[] = '*Total payé : ' . format_price((float) ($order['total'] ?? 0)) . '*';
        $lines[] = 'Mode de règlement : ' . $methodLabel;
        $lines[] = '────────────────────────';
        $lines[] = 'Merci pour votre confiance !';
        $lines[] = 'Élite Business reste à votre écoute au +221 77 473 14 93.';
        $lines[] = 'À très bientôt !';

        $message = implode("\n", $lines);
        $base = $digits !== '' ? "https://wa.me/{$digits}" : 'https://wa.me/';
        return $base . '?text=' . rawurlencode($message);
    }
}
