<!DOCTYPE html>
<html lang="<?= e(\App\Core\Lang::locale()) ?>" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle ?? 'Élite Business | Boutique 3.0 Dakar') ?></title>
    <meta name="description" content="<?= e($metaDescription ?? 'Élite Business — Boutique 3.0 Dakar : High-Tech, Chaussures & Sneakers, Mode, Accessoires et Maison. Livraison rapide partout au Sénégal.') ?>">
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="base-url" content="<?= url('/') ?>">
    <meta name="search-url" content="<?= route('api.search') ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= e($metaTitle ?? 'Élite Business') ?>">
    <meta property="og:description" content="<?= e($metaDescription ?? 'Tout ce que vous aimez, dans une seule boutique.') ?>">
    <meta property="og:image" content="<?= asset('images/og-default.jpg') ?>">
    <meta property="og:type" content="website">

    <!-- PWA & Favicon -->
    <link rel="manifest" href="<?= route('pwa.manifest') ?>">
    <meta name="theme-color" content="#030926">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Élite Business">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('images/favicon-32.png') ?>">
    <link rel="apple-touch-icon" sizes="192x192" href="<?= asset('images/icon-192.png') ?>">

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#030926] text-slate-200 min-h-screen flex flex-col antialiased selection:bg-sky-500 selection:text-white font-sans">

    <?php
        $cart = \App\Models\Cart::getOrCreate();
        $cartSummary = \App\Models\Cart::getSummary((int) $cart['id']);
        $reqPath = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
        $isHome = ($reqPath === '/');
        $isShop = ($reqPath === '/boutique' || $reqPath === '/categories');
        $isCat = static fn(string $slug): bool => str_contains($reqPath, '/categorie/' . $slug);
        $isCustom = str_starts_with($reqPath, '/customisation');
        $isContact = ($reqPath === '/contact');
        $activePill = 'bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] text-white font-bold shadow-[0_4px_20px_rgba(29,122,252,0.55)]';
        $idleLink = 'text-blue-100/80 hover:text-white hover:bg-white/10 font-medium';
    ?>

    <!-- Sleek Luxury Floating Glass Navbar -->
    <header class="sticky top-0 z-50 bg-[#030a32]/75 border-b border-sky-400/15 backdrop-blur-2xl shadow-[0_8px_32px_rgba(2,6,28,0.45)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[76px] gap-4">

                <!-- Brand Logo -->
                <a href="<?= route('home') ?>" class="flex items-center gap-3 group shrink-0">
                    <div class="relative shrink-0">
                        <div class="absolute -inset-0.5 rounded-full bg-sky-400/40 blur-md group-hover:bg-sky-300/60 transition-all"></div>
                        <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business Logo" class="relative h-12 w-12 sm:h-14 sm:w-14 rounded-full object-cover bg-black ring-2 ring-sky-300/80 shadow-[0_0_20px_rgba(56,189,248,0.45)] group-hover:ring-white transition-all duration-300 group-hover:scale-105">
                    </div>
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-black tracking-wide text-white">ÉLITE <span class="text-sky-400">BUSINESS</span></span>
                        <span class="block text-[10px] font-medium tracking-wider text-blue-200/75">Boutique 3.0 Dakar</span>
                    </div>
                </a>

                <!-- Center Frosted Pill Dock Navigation -->
                <nav class="hidden lg:flex items-center gap-1 p-1.5 rounded-full bg-white/[0.04] border border-white/[0.09] backdrop-blur-md text-[12.5px]">
                    <a href="<?= route('home') ?>" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full transition-all <?= $isHome ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                        <span>Accueil</span>
                    </a>

                    <a href="<?= route('shop') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isShop ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <span>Boutique</span>
                    </a>

                    <a href="<?= route('category.show', ['slug' => 'high-tech-smartphones']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isCat('high-tech-smartphones') ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>High-Tech</span>
                    </a>

                    <a href="<?= route('category.show', ['slug' => 'mode-sneakers']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isCat('mode-sneakers') ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>Sneakers</span>
                    </a>

                    <a href="<?= route('category.show', ['slug' => 'montres-bijoux']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isCat('montres-bijoux') ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        <span>Mode</span>
                    </a>

                    <a href="<?= route('category.show', ['slug' => 'maison-electromenager']) ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isCat('maison-electromenager') ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Maison</span>
                    </a>

                    <a href="<?= route('custom') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isCustom ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Customisation</span>
                    </a>

                    <a href="<?= route('contact') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition-all <?= $isContact ? $activePill : $idleLink ?>">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Contact</span>
                    </a>
                </nav>

                <!-- Right Frosted Glass Action Buttons -->
                <div class="flex items-center gap-2">
                    <?php if (admin_auth() || (auth() && \App\Core\Database::fetch('SELECT id FROM admins WHERE email = ? AND is_active = 1', [auth()['email']]))): ?>
                        <a href="<?= route('admin.dashboard') ?>" class="hidden md:inline-flex items-center gap-1.5 px-3.5 h-9 rounded-full bg-sky-500/15 hover:bg-sky-500 border border-sky-400/35 text-sky-200 hover:text-white text-[11px] font-bold transition-all">
                            <span>Admin</span>
                        </a>
                    <?php endif; ?>

                    <button type="button" id="toggle-search-bar" class="w-9 h-9 rounded-full bg-white/[0.05] hover:bg-white/15 border border-white/10 text-blue-100 hover:text-white flex items-center justify-center transition-all cursor-pointer" title="Rechercher" aria-label="Rechercher">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>

                    <a href="<?= route('wishlist') ?>" class="hidden sm:flex w-9 h-9 rounded-full bg-white/[0.05] hover:bg-white/15 border border-white/10 text-blue-100 hover:text-white items-center justify-center transition-all" title="Mes favoris">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </a>

                    <?php if (auth()): ?>
                        <a href="<?= route('account') ?>" class="w-9 h-9 rounded-full bg-sky-500/20 hover:bg-sky-500 border border-sky-400/40 text-white font-bold text-xs flex items-center justify-center transition-all" title="Mon compte (<?= e(auth()['firstname']) ?>)">
                            <?= strtoupper(substr(auth()['firstname'], 0, 1)) ?>
                        </a>
                    <?php else: ?>
                        <a href="<?= route('login') ?>" class="w-9 h-9 rounded-full bg-white/[0.05] hover:bg-white/15 border border-white/10 text-blue-100 hover:text-white flex items-center justify-center transition-all" title="Connexion">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </a>
                    <?php endif; ?>

                    <a href="<?= route('cart') ?>" class="relative inline-flex items-center gap-2 h-9 px-3.5 rounded-full bg-gradient-to-r from-[#0ea5e9] to-[#2563eb] hover:from-[#38bdf8] hover:to-[#1d4ed8] text-white font-bold text-xs shadow-[0_4px_18px_rgba(29,122,252,0.45)] transition-all hover:scale-105" title="Mon panier">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span id="cart-counter" class="min-w-[18px] h-[18px] px-1 rounded-full bg-[#030a32]/85 text-sky-300 text-[10px] font-black flex items-center justify-center">
                            <?= $cartSummary['count'] ?>
                        </span>
                    </a>

                    <button id="mobile-menu-btn" class="lg:hidden w-9 h-9 rounded-full bg-white/[0.06] border border-white/10 text-blue-100 hover:text-white flex items-center justify-center focus:outline-none" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Expandable Live Search Bar -->
            <div id="header-search-drawer" class="hidden pb-4 pt-1 relative">
                <form action="<?= route('shop') ?>" method="GET" class="max-w-2xl mx-auto flex items-center gap-2">
                    <div class="relative flex-1">
                        <input type="text" name="q" id="header-search-input"
                               value="<?= e($_GET['q'] ?? '') ?>"
                               placeholder="Rechercher sneakers, machine café, sac, MacBook, casque..."
                               autocomplete="off"
                               class="w-full bg-[#06113a] text-sm text-white placeholder-blue-200/50 pl-11 pr-4 py-2.5 rounded-full border border-white/20 focus:outline-none focus:border-sky-300 focus:ring-2 focus:ring-sky-400/30 transition-all">
                        <svg class="w-4 h-4 text-blue-200/70 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button type="submit" class="shrink-0 bg-[#1d7afc] hover:bg-sky-400 text-white font-bold text-xs px-5 py-2.5 rounded-full transition-all cursor-pointer">
                        Rechercher
                    </button>
                </form>
                <div id="search-results-dropdown" class="hidden max-w-2xl mx-auto mt-2 glass-dropdown rounded-2xl shadow-2xl p-4 z-50"></div>
            </div>
        </div>

        <!-- Mobile / Tablet Drawer Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-white/10 bg-[#040e3d]/95 backdrop-blur-xl px-4 pt-3 pb-6 space-y-1.5 text-sm">
            <form action="<?= route('shop') ?>" method="GET" class="flex items-center gap-2 mb-3">
                <input type="text" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Rechercher un article..."
                       class="flex-1 bg-[#08195f] text-sm text-white placeholder-blue-200/50 px-4 py-2.5 rounded-full border border-white/15 focus:outline-none focus:border-sky-300">
                <button type="submit" class="shrink-0 bg-[#1d7afc] text-white font-bold text-xs px-4 py-2.5 rounded-full cursor-pointer">OK</button>
            </form>
            <a href="<?= route('home') ?>" class="block px-3.5 py-2 rounded-xl text-white font-semibold bg-white/10">Accueil</a>
            <a href="<?= route('shop') ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">Boutique</a>
            <a href="<?= route('category.show', ['slug' => 'high-tech-smartphones']) ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">High-Tech</a>
            <a href="<?= route('category.show', ['slug' => 'mode-sneakers']) ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">Sneakers</a>
            <a href="<?= route('category.show', ['slug' => 'montres-bijoux']) ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">Mode &amp; Accessoires</a>
            <a href="<?= route('category.show', ['slug' => 'maison-electromenager']) ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">Maison</a>
            <a href="<?= route('custom') ?>" class="block px-3.5 py-2 rounded-xl text-sky-300 font-semibold hover:bg-white/5">Customisation &amp; Designs</a>
            <a href="<?= route('contact') ?>" class="block px-3.5 py-2 rounded-xl text-blue-100 hover:bg-white/5">Contact</a>
        </div>
    </header>

    <script>
        document.getElementById('toggle-search-bar')?.addEventListener('click', () => {
            const drawer = document.getElementById('header-search-drawer');
            if (!drawer) return;
            drawer.classList.toggle('hidden');
            if (!drawer.classList.contains('hidden')) {
                document.getElementById('header-search-input')?.focus();
            }
        });
    </script>

    <!-- Flash Messages -->
    <?php if (flash('success')): ?>
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 px-4 py-3 rounded-xl flex items-center justify-between text-sm">
                <span><?= e(flash('success')) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php
        $frontFlashError = flash('error');
        $frontValidationErrors = errors();
    ?>
    <?php if ($frontFlashError || !empty($frontValidationErrors)): ?>
        <div class="max-w-7xl mx-auto px-4 mt-4 w-full">
            <div class="bg-rose-500/10 border border-rose-500/30 text-rose-200 px-4 py-3 rounded-xl text-sm space-y-1.5" role="alert">
                <p class="font-semibold text-rose-300"><?= e($frontFlashError ?: 'Veuillez corriger les erreurs ci-dessous :') ?></p>
                <?php if (!empty($frontValidationErrors)): ?>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-200/95">
                        <?php foreach ($frontValidationErrors as $errMsg): ?>
                            <li><?= e((string) $errMsg) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main View Content -->
    <main class="flex-1">
        <?= \App\Core\View::section('content') ?>
    </main>

    <!-- Floating WhatsApp Contact Button -->
    <a href="<?= whatsapp_url('Bonjour Élite Business, je souhaite des renseignements sur vos articles') ?>"
       target="_blank" rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-50 bg-[#25D366] hover:bg-[#20ba59] text-white p-4 rounded-full shadow-2xl transition-all transform hover:scale-110 flex items-center justify-center group"
       title="Discuter sur WhatsApp (+221 77 473 14 93)">
        <svg class="w-7 h-7 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
    </a>

    <!-- Footer -->
    <footer class="bg-[#02061a] border-t border-white/10 pt-16 pb-12 text-sm text-slate-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10">
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business Logo" class="h-14 w-14 rounded-full object-cover bg-black ring-2 ring-sky-300/70 shadow-[0_0_18px_rgba(56,189,248,0.35)]">
                    <div>
                        <span class="block text-lg font-black text-white">ÉLITE <span class="text-sky-400">BUSINESS</span></span>
                        <span class="block text-xs text-slate-500">Boutique 3.0 Dakar</span>
                    </div>
                </div>
                <p class="text-slate-400 text-sm max-w-sm leading-relaxed">
                    High-Tech, Chaussures &amp; Sneakers, Mode, Accessoires et Maison. Tout ce que vous aimez, dans une seule boutique avec livraison rapide au Sénégal.
                </p>
                <div class="pt-2 text-xs text-slate-400 space-y-2">
                    <p class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Keur Massar, Après Auchan cité Ucad 1, Dakar</span>
                    </p>
                    <p class="flex items-center gap-2 flex-wrap">
                        <a href="tel:+221774731493" class="inline-flex items-center gap-1.5 hover:text-sky-300">
                            <svg class="w-3.5 h-3.5 text-sky-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            +221 77 473 14 93
                        </a>
                        <span class="text-slate-600">|</span>
                        <span>mbayeboubacar195@gmail.com</span>
                    </p>
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-base">Nos Univers</h4>
                <ul class="space-y-2.5">
                    <li><a href="<?= route('category.show', ['slug' => 'high-tech-smartphones']) ?>" class="hover:text-sky-400 transition-colors">High-Tech</a></li>
                    <li><a href="<?= route('category.show', ['slug' => 'mode-sneakers']) ?>" class="hover:text-sky-400 transition-colors">Chaussures &amp; Sneakers</a></li>
                    <li><a href="<?= route('category.show', ['slug' => 'montres-bijoux']) ?>" class="hover:text-sky-400 transition-colors">Montres &amp; Accessoires</a></li>
                    <li><a href="<?= route('category.show', ['slug' => 'maison-electromenager']) ?>" class="hover:text-sky-400 transition-colors">Maison &amp; Électroménager</a></li>
                    <li><a href="<?= route('category.show', ['slug' => 'gaming-lifestyle']) ?>" class="hover:text-sky-400 transition-colors">Gaming &amp; Lifestyle</a></li>
                    <li><a href="<?= route('custom') ?>" class="text-sky-300 hover:text-sky-200 font-semibold transition-colors">Atelier Customisation</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-base">Informations</h4>
                <ul class="space-y-2.5">
                    <li><a href="<?= route('faq') ?>" class="hover:text-sky-400 transition-colors">FAQ &amp; Livraison</a></li>
                    <li><a href="<?= route('contact') ?>" class="hover:text-sky-400 transition-colors">Contactez-nous</a></li>
                    <li><a href="<?= route('terms') ?>" class="hover:text-sky-400 transition-colors">Conditions Générales</a></li>
                    <li><a href="<?= route('privacy') ?>" class="hover:text-sky-400 transition-colors">Confidentialité</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4 text-base">Paiement Sécurisé</h4>
                <p class="text-xs text-slate-400 mb-3">Règlement mobile instantané sans frais :</p>
                <div class="flex flex-col gap-2 text-xs">
                    <a href="<?= wave_payment_url() ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2.5 bg-white hover:bg-slate-100 px-3.5 py-1.5 rounded-xl shadow-md w-fit transition-transform hover:scale-105" title="Payer via le lien officiel Wave">
                        <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave Officiel" class="h-5 w-auto object-contain">
                    </a>
                    <span class="text-[11px] text-slate-400">0% de frais supplémentaires au Sénégal</span>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 pt-6 border-t border-white/5 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
            <p>&copy; <?= date('Y') ?> ÉLITE BUSINESS. Tous droits réservés.</p>
            <div class="flex items-center gap-4">
                <span>Boutique 3.0 Dakar</span>
                <span class="text-white/20">•</span>
                <a href="<?= route('admin.login') ?>" class="text-slate-400 hover:text-sky-400 transition-colors flex items-center gap-1 font-medium">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Espace Admin
                </a>
            </div>
        </div>
    </footer>

    <!-- 3D Engine & Global App JS -->
    <script src="<?= asset('js/three.min.js') ?>"></script>
    <script src="<?= asset('js/elite3d.js') ?>"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?= route('pwa.sw') ?>', {
                    scope: <?= json_encode(rtrim(parse_url(url('/'), PHP_URL_PATH) ?: '/', '/') . '/') ?>
                }).catch(() => {});
            });
        }
    </script>
</body>
</html>
