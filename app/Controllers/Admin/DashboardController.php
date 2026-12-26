<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Debt;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        // 1. Chiffre d'affaires Global & Périodes
        $totalRevenue = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE payment_status = 'paid'"
        ) ?: 0);

        $salesToday = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE payment_status = 'paid' AND DATE(created_at) = CURDATE()"
        ) ?: 0);

        $salesMonth = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE payment_status = 'paid' AND MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())"
        ) ?: 0);

        // 2. Distinction Ventes Caisse (POS) vs Commandes Web
        $posSalesRevenue = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE order_number LIKE 'EB-VNT-%' AND payment_status = 'paid'"
        ) ?: 0);
        $posSalesCount = (int) (Database::value(
            "SELECT COUNT(*) FROM orders WHERE order_number LIKE 'EB-VNT-%'"
        ) ?: 0);

        $onlineOrdersRevenue = (float) (Database::value(
            "SELECT SUM(total) FROM orders WHERE order_number NOT LIKE 'EB-VNT-%' AND payment_status = 'paid'"
        ) ?: 0);
        $onlineOrdersCount = (int) (Database::value(
            "SELECT COUNT(*) FROM orders WHERE order_number NOT LIKE 'EB-VNT-%'"
        ) ?: 0);

        $totalOrders = (int) Database::value("SELECT COUNT(*) FROM orders");
        $pendingOrders = (int) Database::value("SELECT COUNT(*) FROM orders WHERE status = 'pending' AND order_number NOT LIKE 'EB-VNT-%'");
        $deliveredOrders = (int) Database::value("SELECT COUNT(*) FROM orders WHERE status = 'delivered'");

        // 3. Catalogue & Stock
        $totalProducts = (int) Database::value("SELECT COUNT(*) FROM products");
        $totalCategories = (int) Database::value("SELECT COUNT(*) FROM categories");
        $lowStockCount = (int) Database::value("SELECT COUNT(*) FROM products WHERE stock <= min_stock");

        // 4. Créances & Dettes Clients
        try {
            $debtStats = Debt::stats();
            $activeDebts = Database::fetchAll(
                "SELECT * FROM debts WHERE status != 'paid' ORDER BY due_date ASC, id DESC LIMIT 4"
            );
        } catch (\Throwable) {
            $debtStats = [
                'total_debts' => 0, 'total_paid' => 0, 'total_remaining' => 0,
                'recovery_rate' => 0, 'count_total' => 0, 'count_unpaid' => 0,
                'count_partial' => 0, 'count_paid' => 0, 'count_overdue' => 0
            ];
            $activeDebts = [];
        }

        // 5. Clients & Commandes récentes
        $totalCustomers = (int) Database::value("SELECT COUNT(*) FROM users");
        $recentOrders = Database::fetchAll("SELECT * FROM orders ORDER BY id DESC LIMIT 8");

        // 6. Top Produits vendus
        $topProducts = Database::fetchAll(
            "SELECT p.name, p.sku, p.sales_count, p.stock, p.price, p.sale_price, p.main_image, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             ORDER BY p.sales_count DESC LIMIT 5"
        );

        // 7. Graphique 1 — Évolution des ventes sur 7 derniers jours (POS vs Web)
        $dailyLabels = [];
        $dailyPos = [];
        $dailyWeb = [];
        $dayRows = Database::fetchAll(
            "SELECT DATE(created_at) AS d,
                    SUM(CASE WHEN order_number LIKE 'EB-VNT-%' THEN total ELSE 0 END) AS pos_rev,
                    SUM(CASE WHEN order_number NOT LIKE 'EB-VNT-%' THEN total ELSE 0 END) AS web_rev
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND status != 'cancelled'
             GROUP BY DATE(created_at)"
        );
        $dayMap = [];
        foreach ($dayRows as $r) {
            $dayMap[$r['d']] = ['pos' => (float) $r['pos_rev'], 'web' => (float) $r['web_rev']];
        }
        $frDays = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        for ($i = 6; $i >= 0; $i--) {
            $ts = strtotime("-{$i} days");
            $key = date('Y-m-d', $ts);
            $dailyLabels[] = $frDays[(int) date('w', $ts)] . ' ' . date('d', $ts);
            $dailyPos[] = $dayMap[$key]['pos'] ?? 0.0;
            $dailyWeb[] = $dayMap[$key]['web'] ?? 0.0;
        }

        // 8. Graphique 1b — Évolution mensuelle (6 derniers mois, POS vs Web)
        $monthlyLabels = [];
        $monthlyPos = [];
        $monthlyWeb = [];
        $monthRows = Database::fetchAll(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym,
                    SUM(CASE WHEN order_number LIKE 'EB-VNT-%' THEN total ELSE 0 END) AS pos_rev,
                    SUM(CASE WHEN order_number NOT LIKE 'EB-VNT-%' THEN total ELSE 0 END) AS web_rev
             FROM orders
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH) AND status != 'cancelled'
             GROUP BY ym"
        );
        $monthMap = [];
        foreach ($monthRows as $r) {
            $monthMap[$r['ym']] = ['pos' => (float) $r['pos_rev'], 'web' => (float) $r['web_rev']];
        }
        $frMonths = [1 => 'Jan', 2 => 'Fév', 3 => 'Mar', 4 => 'Avr', 5 => 'Mai', 6 => 'Juin', 7 => 'Juil', 8 => 'Août', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Déc'];
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime("first day of -{$i} months");
            $ym = date('Y-m', $ts);
            $monthlyLabels[] = $frMonths[(int) date('n', $ts)] . ' ' . date('y', $ts);
            $monthlyPos[] = $monthMap[$ym]['pos'] ?? 0.0;
            $monthlyWeb[] = $monthMap[$ym]['web'] ?? 0.0;
        }

        // 9. Graphique 2 — Répartition des ventes par univers/catégorie (Donut)
        $categoryBreakdown = Database::fetchAll(
            "SELECT c.name,
                    COALESCE(SUM(p.sales_count * COALESCE(p.sale_price, p.price)), 0) AS est_revenue,
                    COALESCE(SUM(p.sales_count), 0) AS units
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id
             GROUP BY c.id, c.name
             ORDER BY est_revenue DESC
             LIMIT 6"
        );

        // 10. Graphique 3 — Modes de paiement utilisés
        $paymentBreakdown = Database::fetchAll(
            "SELECT payment_method, COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS amount
             FROM orders
             WHERE status != 'cancelled'
             GROUP BY payment_method
             ORDER BY amount DESC"
        );

        return $this->view('admin/dashboard/index', [
            'metaTitle' => 'Tableau de Bord',
            'salesToday' => $salesToday,
            'salesMonth' => $salesMonth,
            'totalRevenue' => $totalRevenue,
            'posSalesRevenue' => $posSalesRevenue,
            'posSalesCount' => $posSalesCount,
            'onlineOrdersRevenue' => $onlineOrdersRevenue,
            'onlineOrdersCount' => $onlineOrdersCount,
            'totalOrders' => $totalOrders,
            'pendingOrders' => $pendingOrders,
            'deliveredOrders' => $deliveredOrders,
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'lowStockCount' => $lowStockCount,
            'totalCustomers' => $totalCustomers,
            'debtStats' => $debtStats,
            'activeDebts' => $activeDebts,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
            'chartData' => [
                'daily' => ['labels' => $dailyLabels, 'pos' => $dailyPos, 'web' => $dailyWeb],
                'monthly' => ['labels' => $monthlyLabels, 'pos' => $monthlyPos, 'web' => $monthlyWeb],
                'categories' => $categoryBreakdown,
                'payments' => $paymentBreakdown
            ]
        ], 'layouts/admin');
    }
}
