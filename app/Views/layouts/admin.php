<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle ?? 'Administration | Élite Business') ?></title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('images/favicon-32.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script src="<?= asset('js/chart.min.js') ?>"></script>
</head>
<body class="dash-shell text-slate-200 min-h-screen flex font-sans antialiased">

    <?php
        $currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/admin', PHP_URL_PATH) ?: '/admin';
        $isNavActive = static function (string $needle, bool $exact = false) use ($currentUri): bool {
            if ($exact) {
                return rtrim($currentUri, '/') === rtrim($needle, '/') || str_ends_with(rtrim($currentUri, '/'), '/admin/dashboard');
            }
            return str_contains($currentUri, $needle);
        };
        try {
            $pendingDebtsCount = (int) (\App\Core\Database::value("SELECT COUNT(*) FROM debts WHERE status != 'paid'") ?: 0);
        } catch (\Throwable) {
            $pendingDebtsCount = 0;
        }
        try {
            $pendingOrdersBadge = (int) (\App\Core\Database::value("SELECT COUNT(*) FROM orders WHERE status = 'pending' AND order_number NOT LIKE 'EB-VNT-%'") ?: 0);
        } catch (\Throwable) {
            $pendingOrdersBadge = 0;
        }
    ?>

    <!-- Left Workspace Sidebar (Agentix-inspired Dark Obsidian + White Active Pill) -->
    <aside class="w-64 bg-[#070a12]/95 border-r border-white/[0.06] flex flex-col shrink-0 sticky top-0 h-screen">
        <!-- Brand Header -->
        <div class="px-5 py-5 border-b border-white/[0.06] flex items-center justify-between">
            <a href="<?= route('admin.dashboard') ?>" class="flex items-center gap-3 group">
                <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business" class="h-11 w-11 rounded-full object-cover bg-black ring-2 ring-sky-300/75 shadow-md shadow-sky-500/30">
                <div class="leading-tight">
                    <span class="block text-sm font-black tracking-tight text-white">Élite <span class="text-sky-400">Business</span></span>
                    <span class="block text-[10px] text-slate-500 font-medium">Espace Admin</span>
                </div>
            </a>
            <span class="w-2 h-2 rounded-full bg-sky-400 shadow-[0_0_8px_#38bdf8]" title="Système actif"></span>
        </div>

        <!-- Grouped Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto text-[13px]">
            <div>
                <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Pilotage</div>
                <div class="space-y-1">
                    <a href="<?= route('admin.dashboard') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/admin', true) ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                        <span>Tableau de Bord</span>
                    </a>
                    <a href="<?= route('admin.sales.create') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/ventes/nouvelle') ? 'dash-nav-active' : 'text-sky-300 bg-sky-500/10 border border-sky-400/20 hover:bg-sky-500/20 hover:text-white font-semibold' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Nouvelle Vente (Caisse)</span>
                    </a>
                </div>
            </div>

            <div>
                <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Ventes & Finances</div>
                <div class="space-y-1">
                    <a href="<?= route('admin.orders') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/commandes') ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            <span>Commandes Web</span>
                        </span>
                        <?php if ($pendingOrdersBadge > 0): ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-sky-500/20 text-sky-300"><?= $pendingOrdersBadge ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= route('admin.sales') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= ($isNavActive('/ventes') && !$isNavActive('/ventes/nouvelle')) ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>Historique Caisse</span>
                    </a>
                    <a href="<?= route('admin.debts') ?>"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/creances') ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Créances & Dettes</span>
                        </span>
                        <?php if ($pendingDebtsCount > 0): ?>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-500/20 text-rose-300 border border-rose-500/30"><?= $pendingDebtsCount ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>

            <div>
                <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Catalogue Boutique</div>
                <div class="space-y-1">
                    <a href="<?= route('admin.products') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/produits') ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Articles & Stock</span>
                    </a>
                    <a href="<?= route('admin.categories') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/categories') ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Univers & Catégories</span>
                    </a>
                    <a href="<?= route('admin.custom') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/custom') ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Custom & Designs</span>
                    </a>
                </div>
            </div>

            <div class="pt-3 border-t border-white/[0.06]">
                <a href="<?= route('home') ?>" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-400 hover:text-sky-300 hover:bg-white/[0.04] transition-all">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>Voir la Boutique 3D</span>
                </a>
            </div>
        </nav>

        <!-- Bottom Admin Profile -->
        <div class="p-4 border-t border-white/[0.06] flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-sky-400 to-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">
                    <?= strtoupper(substr(admin_auth()['firstname'] ?? 'E', 0, 1)) ?>
                </div>
                <div class="text-xs min-w-0">
                    <p class="font-bold text-white truncate"><?= e(admin_auth()['firstname'] ?? 'Admin') ?></p>
                    <p class="text-[10px] text-slate-500 truncate"><?= e(admin_auth()['role_name'] ?? 'Super Admin') ?></p>
                </div>
            </div>
            <form action="<?= route('admin.logout') ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="text-slate-400 hover:text-rose-400 transition-colors p-1.5 rounded-lg hover:bg-white/5 cursor-pointer" title="Déconnexion">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Workspace Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Utility Bar (Exact Agentix Workspace Style) -->
        <header class="h-16 border-b border-white/[0.06] bg-[#070a12]/70 backdrop-blur-xl flex items-center justify-between px-6 lg:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <span class="text-slate-500">Espace Admin</span>
                <span class="text-slate-600">/</span>
                <span class="text-white font-semibold"><?= e($metaTitle ?? 'Tableau de Bord') ?></span>
            </div>

            <div class="flex items-center gap-3">
                <a href="<?= route('admin.debts.create') ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.09] border border-white/[0.08] text-slate-200 text-xs font-semibold transition-all">
                    <span>+ Créance</span>
                </a>
                <a href="<?= route('admin.sales.create') ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs font-bold shadow-lg shadow-sky-500/25 transition-all">
                    <span>+ Vente Boutique</span>
                </a>
            </div>
        </header>

        <main class="p-6 lg:p-8 flex-1 max-w-[1440px] w-full mx-auto">
            <?php if ($flashSuccess = flash('success')): ?>
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2.5 shadow-lg">
                    <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span><?= e($flashSuccess) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($flashError = flash('error')): ?>
                <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-300 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2.5 shadow-lg">
                    <span class="w-5 h-5 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </span>
                    <span><?= e($flashError) ?></span>
                </div>
            <?php endif; ?>

            <?= \App\Core\View::section('content') ?>
        </main>
    </div>

    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
