<?php \App\Core\View::start('content'); ?>

<?php
$catColors = ['#38bdf8', '#0ea5e9', '#2563eb', '#6366f1', '#22d3ee', '#818cf8'];
$totalCatEst = array_sum(array_map(fn($c) => (float) $c['est_revenue'], $chartData['categories'] ?? []));
$waveShare = 0.0;
$posShare = $totalRevenue > 0 ? round(($posSalesRevenue / $totalRevenue) * 100) : 0;
$webShare = $totalRevenue > 0 ? round(($onlineOrdersRevenue / $totalRevenue) * 100) : 0;
foreach ($chartData['payments'] ?? [] as $pm) {
    if ($pm['payment_method'] === 'wave' && $totalRevenue > 0) {
        $waveShare = round(((float) $pm['amount'] / $totalRevenue) * 100);
    }
}
?>

<div class="space-y-6">

    <!-- HEADER ROW (EXACT AGENTIX WORKSPACE STYLE IN ÉLITE BLUE) -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Tableau de Bord</h1>
            <p class="text-xs text-slate-400 mt-1">Suivi en temps réel des ventes, revenus multi-univers et recouvrement des créances.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <!-- Segmented Period Switcher -->
            <div class="inline-flex items-center p-1 rounded-xl bg-[#0c1220] border border-white/[0.07] text-xs">
                <button type="button" id="btn-period-daily" class="px-3.5 py-1.5 rounded-lg bg-sky-500 text-white font-bold transition-all cursor-pointer">
                    7 Jours
                </button>
                <button type="button" id="btn-period-monthly" class="px-3.5 py-1.5 rounded-lg text-slate-400 hover:text-white font-semibold transition-all cursor-pointer">
                    6 Mois
                </button>
            </div>

            <a href="<?= route('admin.debts') ?>" class="px-4 py-2.5 rounded-xl bg-[#0e1526] hover:bg-[#152038] border border-white/[0.08] text-slate-200 font-bold text-xs transition-all">
                Créances (<?= $debtStats['count_unpaid'] + $debtStats['count_partial'] ?>)
            </a>
            <a href="<?= route('admin.sales.create') ?>" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition-all">
                + Enregistrer Vente
            </a>
        </div>
    </div>

    <!-- ROW 1 : 5-CARD KPI STRIP (RESPONSIVE MOBILE 1 -> 2 -> 3 -> 5 COLS) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">

        <!-- KPI 1 : Commandes Globales -->
        <div class="dash-card p-5 rounded-2xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-400">Commandes totales</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-400/20">
                    <?= $pendingOrders ?> en attente
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-black text-white font-mono"><?= $totalOrders ?></span>
                <span class="text-[11px] text-slate-500">dossiers</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/[0.06] flex justify-between text-[11px] text-slate-400">
                <span>En ligne : <strong class="text-white"><?= $onlineOrdersCount ?></strong></span>
                <span>Boutique : <strong class="text-sky-400"><?= $posSalesCount ?></strong></span>
            </div>
        </div>

        <!-- KPI 2 : Ventes Caisse (POS) -->
        <div class="dash-card p-5 rounded-2xl flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-400">Ventes en Boutique</span>
                <span class="w-2 h-2 rounded-full bg-sky-400"></span>
            </div>
            <div class="mt-3">
                <span class="text-xl xl:text-2xl font-black text-white font-mono block truncate"><?= format_price($posSalesRevenue) ?></span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/[0.06] flex justify-between text-[11px] text-slate-400">
                <span>Aujourd'hui</span>
                <strong class="text-sky-400 font-mono"><?= format_price($salesToday) ?></strong>
            </div>
        </div>

        <!-- KPI 3 : Créances & Dettes à Recouvrer -->
        <a href="<?= route('admin.debts') ?>" class="dash-card p-5 rounded-2xl flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-400 group-hover:text-sky-300 transition-colors">Créances à recouvrer</span>
                <?php if ($debtStats['count_overdue'] > 0): ?>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30">
                        <?= $debtStats['count_overdue'] ?> retard
                    </span>
                <?php else: ?>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300">À jour</span>
                <?php endif; ?>
            </div>
            <div class="mt-3">
                <span class="text-xl xl:text-2xl font-black text-rose-400 font-mono block truncate"><?= format_price($debtStats['total_remaining']) ?></span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/[0.06] flex justify-between text-[11px] text-slate-400">
                <span>Recouvré</span>
                <strong class="text-emerald-400"><?= $debtStats['recovery_rate'] ?>%</strong>
            </div>
        </a>

        <!-- KPI 4 : HERO SOLID ELECTRIC BLUE CARD (EXACT VIDEO SIGNATURE CARD!) -->
        <div class="dash-hero-blue p-5 rounded-2xl flex flex-col justify-between text-white relative overflow-hidden">
            <div class="absolute -right-6 -top-6 w-28 h-28 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
            <div class="flex items-center justify-between relative z-10">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-100">Chiffre d'Affaires</span>
                <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-white/20 text-white backdrop-blur-sm">EN DIRECT</span>
            </div>
            <div class="mt-3 relative z-10">
                <span class="text-xl xl:text-2xl font-black font-mono block truncate"><?= format_price($totalRevenue) ?></span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/20 flex justify-between text-[11px] text-sky-50 relative z-10">
                <span>Ce mois-ci</span>
                <strong class="font-mono font-extrabold"><?= format_price($salesMonth) ?></strong>
            </div>
        </div>

        <!-- KPI 5 : Catalogue Multi-Univers & Stocks -->
        <a href="<?= route('admin.products') ?>" class="dash-card p-5 rounded-2xl flex flex-col justify-between group">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold text-slate-400 group-hover:text-sky-300 transition-colors">Catalogue & Stock</span>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $lowStockCount > 0 ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/15 text-emerald-300' ?>">
                    <?= $lowStockCount > 0 ? $lowStockCount . ' bas' : 'OK' ?>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-3xl font-black text-white font-mono"><?= $totalProducts ?></span>
                <span class="text-[11px] text-slate-500">articles</span>
            </div>
            <div class="mt-3 pt-2.5 border-t border-white/[0.06] flex justify-between text-[11px] text-slate-400">
                <span><?= $totalCategories ?> univers</span>
                <strong class="text-white"><?= $totalCustomers ?> clients</strong>
            </div>
        </a>

    </div>

    <!-- ROW 2 : CHARTS ANALYTICS GRID (AREA SPLINE + DONUT GAUGE + PROGRESS BREAKDOWN) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- CHART 1 : ÉVOLUTION DES VENTES (SPLINE AREA CHART) -->
        <div class="lg:col-span-6 dash-card p-4 sm:p-6 rounded-2xl flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-sm font-extrabold text-white">Évolution des Ventes</h2>
                    <p id="sales-chart-subtitle" class="text-[11px] text-slate-400">Comparatif Ventes en Boutique vs Commandes en Ligne — 7 derniers jours</p>
                </div>
                <div class="flex items-center gap-4 text-[11px]">
                    <span class="flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]"></span>Ventes Boutique
                    </span>
                    <span class="flex items-center gap-1.5 text-slate-300">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-400 shadow-[0_0_8px_#818cf8]"></span>Commandes en Ligne
                    </span>
                </div>
            </div>

            <div class="relative h-[240px] w-full">
                <canvas id="salesEvolutionChart"></canvas>
            </div>
        </div>

        <!-- CHART 2 : RÉPARTITION PAR UNIVERS (RADIAL DONUT GAUGE) -->
        <div class="lg:col-span-3 dash-card p-6 rounded-2xl flex flex-col justify-between">
            <div class="mb-3">
                <h2 class="text-sm font-extrabold text-white">Performance Univers</h2>
                <p class="text-[11px] text-slate-400">Volume estimé par rayon</p>
            </div>

            <div class="relative h-[185px] flex items-center justify-center">
                <canvas id="categoryDonutChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-xl font-black text-white font-mono"><?= $totalCategories ?></span>
                    <span class="text-[10px] uppercase tracking-wider text-sky-400 font-bold">Rayons</span>
                </div>
            </div>

            <div class="mt-3 space-y-1.5">
                <?php foreach (array_slice($chartData['categories'] ?? [], 0, 3) as $ci => $catRow): ?>
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="flex items-center gap-2 text-slate-300 truncate">
                            <span class="w-2 h-2 rounded-full shrink-0" style="background: <?= $catColors[$ci % count($catColors)] ?>"></span>
                            <span class="truncate"><?= e($catRow['name']) ?></span>
                        </span>
                        <span class="font-mono font-bold text-white shrink-0"><?= (int) $catRow['units'] ?> v.</span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CHART 3 : BARRES DE PROGRESSION CANAUX & RECOUVREMENT CRÉANCES -->
        <div class="lg:col-span-3 dash-card p-6 rounded-2xl flex flex-col justify-between space-y-4">
            <div>
                <h2 class="text-sm font-extrabold text-white">Canaux & Recouvrement</h2>
                <p class="text-[11px] text-slate-400">Santé financière et encaissements</p>
            </div>

            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-[11px] mb-1.5">
                        <span class="text-slate-300 font-medium">Recouvrement Créances</span>
                        <span class="font-mono font-bold text-emerald-400"><?= $debtStats['recovery_rate'] ?>%</span>
                    </div>
                    <div class="h-2 rounded-full bg-white/[0.06] overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-300" style="width: <?= min(100, (float) $debtStats['recovery_rate']) ?>%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-[11px] mb-1.5">
                        <span class="text-slate-300 font-medium">Ventes en Boutique</span>
                        <span class="font-mono font-bold text-sky-400"><?= $posShare ?>%</span>
                    </div>
                    <div class="h-2 rounded-full bg-white/[0.06] overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-sky-500 to-blue-500" style="width: <?= min(100, $posShare) ?>%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-[11px] mb-1.5">
                        <span class="text-slate-300 font-medium">Boutique En Ligne</span>
                        <span class="font-mono font-bold text-indigo-400"><?= $webShare ?>%</span>
                    </div>
                    <div class="h-2 rounded-full bg-white/[0.06] overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-sky-400" style="width: <?= min(100, $webShare) ?>%"></div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between text-[11px] mb-1.5">
                        <span class="text-slate-300 font-medium">Paiements Wave</span>
                        <span class="font-mono font-bold text-cyan-300"><?= $waveShare ?>%</span>
                    </div>
                    <div class="h-2 rounded-full bg-white/[0.06] overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-cyan-400 to-sky-500" style="width: <?= min(100, $waveShare) ?>%"></div>
                    </div>
                </div>
            </div>

            <a href="<?= route('admin.debts.create') ?>" class="w-full py-2.5 rounded-xl bg-sky-500/15 hover:bg-sky-500 text-sky-300 hover:text-white border border-sky-400/25 text-center text-xs font-bold transition-all block">
                + Enregistrer une Créance
            </a>
        </div>

    </div>

    <!-- ROW 3 : OPERATIONAL QUEUE & ACTIVE DEBTS / TOP PRODUCTS -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

        <!-- Left : Live Orders & POS Queue -->
        <div class="lg:col-span-7 dash-card p-4 sm:p-6 rounded-2xl space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/[0.06] pb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-white">File des Ventes & Commandes Récentes</h3>
                    <p class="text-[11px] text-slate-400">Transactions boutique et commandes en ligne</p>
                </div>
                <div class="flex items-center gap-1.5 text-[11px]">
                    <button type="button" data-order-filter="all" class="order-filter-btn px-3 py-1 rounded-lg bg-white text-[#070a12] font-bold cursor-pointer">Toutes</button>
                    <button type="button" data-order-filter="pos" class="order-filter-btn px-3 py-1 rounded-lg bg-white/[0.05] text-slate-400 hover:text-white font-semibold cursor-pointer">Boutique</button>
                    <button type="button" data-order-filter="web" class="order-filter-btn px-3 py-1 rounded-lg bg-white/[0.05] text-slate-400 hover:text-white font-semibold cursor-pointer">En ligne</button>
                </div>
            </div>

            <div class="overflow-x-auto -mx-4 px-4 sm:mx-0 sm:px-0">
                <table class="w-full min-w-[540px] text-left text-xs">
                    <thead>
                        <tr class="text-slate-500 border-b border-white/[0.06] uppercase text-[10px] tracking-wider">
                            <th class="pb-3">Canal</th>
                            <th class="pb-3">Référence</th>
                            <th class="pb-3">Client</th>
                            <th class="pb-3">Montant</th>
                            <th class="pb-3">Statut</th>
                            <th class="pb-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.05]">
                        <?php if (empty($recentOrders)): ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">Aucune transaction enregistrée pour l'instant.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $o): ?>
                                <?php $isSale = str_starts_with($o['order_number'], 'EB-VNT-'); ?>
                                <tr class="order-row hover:bg-white/[0.02] transition-colors" data-channel="<?= $isSale ? 'pos' : 'web' ?>">
                                    <td class="py-3">
                                        <?php if ($isSale): ?>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-sky-500/15 text-sky-300 border border-sky-400/25">Boutique</span>
                                        <?php else: ?>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-500/15 text-indigo-300 border border-indigo-400/25">En ligne</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 font-mono font-bold text-white"><?= e($o['order_number']) ?></td>
                                    <td class="py-3">
                                        <div class="text-slate-200 font-medium"><?= e($o['customer_firstname']) ?> <?= e($o['customer_lastname']) ?></div>
                                        <div class="text-[10px] text-slate-500"><?= e($o['customer_phone']) ?></div>
                                    </td>
                                    <td class="py-3 font-mono font-bold text-sky-300"><?= format_price($o['total']) ?></td>
                                    <td class="py-3">
                                        <?php
                                            $statusLabels = [
                                                'pending' => 'En attente',
                                                'confirmed' => 'Confirmée',
                                                'processing' => 'Préparation',
                                                'shipped' => 'Expédiée',
                                                'delivered' => 'Livrée',
                                                'cancelled' => 'Annulée',
                                                'refunded' => 'Remboursée',
                                            ];
                                            $stLabel = $statusLabels[$o['status']] ?? $o['status'];
                                        ?>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= in_array($o['status'], ['confirmed', 'delivered'], true) ? 'bg-emerald-500/15 text-emerald-300' : 'bg-amber-500/15 text-amber-300' ?>">
                                            <?= e($stLabel) ?>
                                        </span>
                                    </td>
                                    <td class="py-3 text-right">
                                        <a href="<?= route('admin.orders.show', ['id' => $o['id']]) ?>" class="text-slate-300 hover:text-sky-400 font-semibold">Ouvrir &rarr;</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right : Créances Actives & Top Articles 3D -->
        <div class="lg:col-span-5 space-y-5">
            <!-- Créances en cours -->
            <div class="dash-card p-6 rounded-2xl space-y-3.5">
                <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                    <div>
                        <h3 class="text-sm font-extrabold text-white">Créances Actives à Suivre</h3>
                        <p class="text-[11px] text-slate-400">Reste total : <strong class="text-rose-400 font-mono"><?= format_price($debtStats['total_remaining']) ?></strong></p>
                    </div>
                    <a href="<?= route('admin.debts') ?>" class="text-xs text-sky-400 hover:underline font-semibold">Tout gérer</a>
                </div>

                <?php if (empty($activeDebts)): ?>
                    <p class="text-xs text-slate-500 py-3 text-center">Aucune créance impayée en cours.</p>
                <?php else: ?>
                    <div class="space-y-2.5">
                        <?php foreach ($activeDebts as $ad): ?>
                            <a href="<?= route('admin.debts.show', ['id' => $ad['id']]) ?>" class="flex items-center justify-between gap-3 p-3 rounded-xl bg-white/[0.025] hover:bg-sky-500/10 border border-white/[0.05] hover:border-sky-400/30 transition-all">
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-white truncate"><?= e($ad['customer_name']) ?></div>
                                    <div class="text-[10px] text-slate-400 truncate"><?= e($ad['debt_number']) ?> • <?= e($ad['customer_phone']) ?></div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-xs font-mono font-black text-rose-400"><?= format_price($ad['remaining_amount']) ?></div>
                                    <div class="text-[10px] text-slate-500"><?= !empty($ad['due_date']) ? 'Éch. ' . date('d/m', strtotime($ad['due_date'])) : 'Sans échéance' ?></div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Top Articles -->
            <div class="dash-card p-6 rounded-2xl space-y-3.5">
                <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                    <h3 class="text-sm font-extrabold text-white">Top Articles Multi-Univers</h3>
                    <a href="<?= route('admin.products') ?>" class="text-xs text-sky-400 hover:underline font-semibold">Stock</a>
                </div>

                <div class="space-y-2.5">
                    <?php foreach ($topProducts as $tp): ?>
                        <div class="flex items-center justify-between gap-3 p-2 rounded-xl hover:bg-white/[0.03] transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="<?= asset('images/' . ($tp['main_image'] ?? 'products/sneakers-3d.png')) ?>" alt="<?= e($tp['name']) ?>" class="w-10 h-10 rounded-xl bg-[#0b1224] object-contain p-1 border border-white/10 shrink-0">
                                <div class="min-w-0">
                                    <h4 class="text-xs font-bold text-white truncate"><?= e($tp['name']) ?></h4>
                                    <span class="text-[10px] <?= $tp['stock'] <= 3 ? 'text-rose-400 font-bold' : 'text-slate-400' ?>">
                                        <?= e($tp['category_name'] ?? 'Boutique') ?> • Stock : <?= (int) $tp['stock'] ?>
                                    </span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-bold text-sky-400 block"><?= (int) $tp['sales_count'] ?> vendus</span>
                                <span class="text-[10px] text-slate-400 font-mono"><?= format_price($tp['sale_price'] ?? $tp['price']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartPayload = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE) ?>;

    // 1. Sales Evolution Spline Area Chart (Chart.js)
    const salesCanvas = document.getElementById('salesEvolutionChart');
    let salesChart = null;

    if (salesCanvas && typeof Chart !== 'undefined') {
        const ctx = salesCanvas.getContext('2d');

        const posGradient = ctx.createLinearGradient(0, 0, 0, 240);
        posGradient.addColorStop(0, 'rgba(14, 165, 233, 0.42)');
        posGradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)');

        const webGradient = ctx.createLinearGradient(0, 0, 0, 240);
        webGradient.addColorStop(0, 'rgba(99, 102, 241, 0.35)');
        webGradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');

        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartPayload.daily.labels,
                datasets: [
                    {
                        label: 'Ventes Boutique',
                        data: chartPayload.daily.pos,
                        borderColor: '#38bdf8',
                        backgroundColor: posGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#38bdf8'
                    },
                    {
                        label: 'Commandes en Ligne',
                        data: chartPayload.daily.web,
                        borderColor: '#818cf8',
                        backgroundColor: webGradient,
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.42,
                        pointRadius: 3,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#818cf8'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0b1224',
                        borderColor: 'rgba(56, 189, 248, 0.35)',
                        borderWidth: 1,
                        titleColor: '#f8fafc',
                        bodyColor: '#bae6fd',
                        padding: 12,
                        callbacks: {
                            label: (c) => ` ${c.dataset.label} : ${Number(c.raw || 0).toLocaleString('fr-FR')} FCFA`
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(148, 163, 184, 0.06)', drawBorder: false },
                        ticks: { color: '#64748b', font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(148, 163, 184, 0.06)', drawBorder: false },
                        ticks: {
                            color: '#64748b',
                            font: { size: 10 },
                            callback: (val) => val >= 1000 ? (val / 1000) + 'k' : val
                        }
                    }
                }
            }
        });

        // Period switcher
        const btnDaily = document.getElementById('btn-period-daily');
        const btnMonthly = document.getElementById('btn-period-monthly');
        const subtitle = document.getElementById('sales-chart-subtitle');

        function setPeriod(mode) {
            const src = chartPayload[mode];
            salesChart.data.labels = src.labels;
            salesChart.data.datasets[0].data = src.pos;
            salesChart.data.datasets[1].data = src.web;
            salesChart.update();

            if (mode === 'daily') {
                btnDaily.className = 'px-3.5 py-1.5 rounded-lg bg-sky-500 text-white font-bold transition-all cursor-pointer';
                btnMonthly.className = 'px-3.5 py-1.5 rounded-lg text-slate-400 hover:text-white font-semibold transition-all cursor-pointer';
                if (subtitle) subtitle.textContent = 'Comparatif Ventes en Boutique vs Commandes en Ligne — 7 derniers jours';
            } else {
                btnMonthly.className = 'px-3.5 py-1.5 rounded-lg bg-sky-500 text-white font-bold transition-all cursor-pointer';
                btnDaily.className = 'px-3.5 py-1.5 rounded-lg text-slate-400 hover:text-white font-semibold transition-all cursor-pointer';
                if (subtitle) subtitle.textContent = 'Comparatif Ventes en Boutique vs Commandes en Ligne — 6 derniers mois';
            }
        }

        btnDaily?.addEventListener('click', () => setPeriod('daily'));
        btnMonthly?.addEventListener('click', () => setPeriod('monthly'));
    }

    // 2. Category Radial Donut Gauge
    const donutCanvas = document.getElementById('categoryDonutChart');
    if (donutCanvas && typeof Chart !== 'undefined') {
        const cats = chartPayload.categories || [];
        new Chart(donutCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: cats.map(c => c.name),
                datasets: [{
                    data: cats.map(c => Math.max(1, Number(c.units || 0))),
                    backgroundColor: ['#38bdf8', '#0ea5e9', '#2563eb', '#6366f1', '#22d3ee', '#818cf8'],
                    borderColor: '#0a0e18',
                    borderWidth: 3,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0b1224',
                        borderColor: 'rgba(56, 189, 248, 0.35)',
                        borderWidth: 1,
                        callbacks: {
                            label: (c) => ` ${c.label} : ${c.raw} ventes`
                        }
                    }
                }
            }
        });
    }

    // 3. Orders Queue Channel Filter
    document.querySelectorAll('.order-filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.orderFilter;
            document.querySelectorAll('.order-filter-btn').forEach(b => {
                b.className = 'order-filter-btn px-3 py-1 rounded-lg bg-white/[0.05] text-slate-400 hover:text-white font-semibold cursor-pointer';
            });
            btn.className = 'order-filter-btn px-3 py-1 rounded-lg bg-white text-[#070a12] font-bold cursor-pointer';

            document.querySelectorAll('.order-row').forEach(row => {
                row.style.display = (filter === 'all' || row.dataset.channel === filter) ? '' : 'none';
            });
        });
    });
});
</script>

<?php \App\Core\View::stop(); ?>
