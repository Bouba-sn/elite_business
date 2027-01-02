<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle ?? 'Administration | Élite Business') ?></title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <link rel="manifest" href="<?= route('pwa.manifest') ?>">
    <meta name="theme-color" content="#030926">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('images/favicon-32.png') ?>">
    <link rel="apple-touch-icon" sizes="192x192" href="<?= asset('images/icon-192.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script src="<?= asset('js/chart.min.js') ?>"></script>
</head>
<body class="dash-shell text-slate-200 min-h-screen flex font-sans antialiased overflow-x-hidden">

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

    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm hidden lg:hidden" aria-hidden="true"></div>

    <!-- Left Workspace Sidebar (Responsive Mobile Drawer + Desktop Collapsible/Hideable) -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#070a12]/98 border-r border-white/[0.06] flex flex-col shrink-0 h-screen -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 transition-all duration-300 ease-out">
        <!-- Brand Header -->
        <div class="px-4 py-4 border-b border-white/[0.06] flex items-center justify-between gap-2">
            <a href="<?= route('admin.dashboard') ?>" class="flex items-center gap-2.5 group min-w-0">
                <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business" class="h-10 w-10 rounded-full object-cover bg-black ring-2 ring-sky-300/75 shadow-md shadow-sky-500/30 shrink-0">
                <div class="leading-tight min-w-0">
                    <span class="block text-sm font-black tracking-tight text-white truncate">Élite <span class="text-sky-400">Business</span></span>
                    <span class="block text-[10px] text-slate-500 font-medium">Espace Admin</span>
                </div>
            </a>
            <button type="button" id="btn-close-sidebar"
                    class="w-8 h-8 rounded-lg bg-white/[0.05] hover:bg-white/15 text-slate-300 hover:text-white flex items-center justify-center transition-colors cursor-pointer shrink-0 focus:outline-none focus:ring-2 focus:ring-sky-400"
                    title="Masquer le menu" aria-label="Masquer le menu latéral">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/></svg>
            </button>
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
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= ($isNavActive('/custom') && !$isNavActive('/custom/enregistrer')) ? 'dash-nav-active' : 'text-slate-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Custom &amp; Designs</span>
                    </a>
                    <a href="<?= route('admin.custom.create') ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all <?= $isNavActive('/custom/enregistrer') ? 'dash-nav-active' : 'text-sky-300/90 hover:text-white hover:bg-sky-500/10' ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Enregistrer Customisation</span>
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
    <div class="flex-1 flex flex-col min-w-0 w-full overflow-x-hidden">
        <!-- Top Utility Bar (Responsive Mobile + Sidebar Toggle) -->
        <header class="h-16 border-b border-white/[0.06] bg-[#070a12]/80 backdrop-blur-xl flex items-center justify-between gap-2 px-3 sm:px-6 lg:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" id="btn-toggle-sidebar"
                        class="w-9 h-9 rounded-xl bg-white/[0.06] hover:bg-sky-500/20 border border-white/10 hover:border-sky-400/40 text-slate-200 hover:text-white flex items-center justify-center transition-all cursor-pointer shrink-0 focus:outline-none focus:ring-2 focus:ring-sky-400"
                        title="Afficher / Masquer le menu latéral" aria-label="Afficher ou masquer le menu latéral" aria-expanded="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="flex items-center gap-1.5 text-xs text-slate-400 min-w-0">
                    <span class="hidden sm:inline text-slate-500 shrink-0">Espace Admin</span>
                    <span class="hidden sm:inline text-slate-600 shrink-0">/</span>
                    <span class="text-white font-semibold truncate"><?= e($metaTitle ?? 'Tableau de Bord') ?></span>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="<?= route('admin.custom.create') ?>" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-sky-500/10 hover:bg-sky-500/20 border border-sky-400/25 text-sky-300 text-xs font-semibold transition-all whitespace-nowrap">
                    <span>+ Customisation</span>
                </a>
                <a href="<?= route('admin.debts.create') ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/[0.04] hover:bg-white/[0.09] border border-white/[0.08] text-slate-200 text-xs font-semibold transition-all">
                    <span>+ Créance</span>
                </a>
                <a href="<?= route('admin.sales.create') ?>" class="inline-flex items-center gap-1.5 px-3 sm:px-4 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs font-bold shadow-lg shadow-sky-500/25 transition-all whitespace-nowrap">
                    <span class="sm:hidden">+ Vente</span>
                    <span class="hidden sm:inline">+ Vente Boutique</span>
                </a>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8 flex-1 max-w-[1440px] w-full mx-auto">
            <?php if ($flashSuccess = flash('success')): ?>
                <div class="mb-6 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2.5 shadow-lg">
                    <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span><?= e($flashSuccess) ?></span>
                </div>
            <?php endif; ?>
            <?php
                $flashError = flash('error');
                $validationErrors = errors();
            ?>
            <?php if ($flashError || !empty($validationErrors)): ?>
                <div class="mb-6 bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3.5 rounded-2xl text-xs shadow-lg" role="alert">
                    <div class="flex items-start gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </span>
                        <div class="space-y-1.5 min-w-0">
                            <p class="font-bold text-rose-300"><?= e($flashError ?: 'Veuillez corriger les erreurs ci-dessous :') ?></p>
                            <?php if (!empty($validationErrors)): ?>
                                <ul class="list-disc list-inside space-y-1 text-rose-200/95 font-medium">
                                    <?php foreach ($validationErrors as $errMsg): ?>
                                        <li><?= e((string) $errMsg) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?= \App\Core\View::section('content') ?>
        </main>
    </div>

    <script>
    (function () {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('admin-sidebar-backdrop');
        const toggleBtn = document.getElementById('btn-toggle-sidebar');
        const closeBtn = document.getElementById('btn-close-sidebar');
        if (!sidebar) return;

        const STORAGE_KEY = 'eb_admin_sidebar_collapsed';
        const isDesktop = () => window.matchMedia('(min-width: 1024px)').matches;

        const openMobile = () => {
            sidebar.classList.add('is-open');
            backdrop?.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            toggleBtn?.setAttribute('aria-expanded', 'true');
        };

        const closeMobile = () => {
            sidebar.classList.remove('is-open');
            backdrop?.classList.add('hidden');
            document.body.style.overflow = '';
            toggleBtn?.setAttribute('aria-expanded', 'false');
        };

        const setDesktopCollapsed = (collapsed) => {
            sidebar.classList.toggle('is-collapsed', collapsed);
            toggleBtn?.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            try { localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0'); } catch {}
        };

        // Restore desktop preference on load
        try {
            if (isDesktop() && localStorage.getItem(STORAGE_KEY) === '1') {
                sidebar.classList.add('is-collapsed');
                toggleBtn?.setAttribute('aria-expanded', 'false');
            }
        } catch {}

        toggleBtn?.addEventListener('click', () => {
            if (isDesktop()) {
                setDesktopCollapsed(!sidebar.classList.contains('is-collapsed'));
            } else if (sidebar.classList.contains('is-open')) {
                closeMobile();
            } else {
                openMobile();
            }
        });

        closeBtn?.addEventListener('click', () => {
            if (isDesktop()) {
                setDesktopCollapsed(true);
            } else {
                closeMobile();
            }
        });

        backdrop?.addEventListener('click', closeMobile);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !isDesktop() && sidebar.classList.contains('is-open')) {
                closeMobile();
            }
        });

        window.addEventListener('resize', () => {
            if (isDesktop()) {
                closeMobile();
            }
        });
    })();
    </script>
    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
