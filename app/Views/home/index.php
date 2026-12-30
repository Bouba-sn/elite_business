<?php \App\Core\View::start('content'); ?>

<?php
// Resolve direct links for the flagship 3D objects displayed on the Hero Podium
$podiumSlugMap = [
    'laptop' => 'apple-macbook-pro-14-m3-pro',
    'sneaker' => 'sneakers-elite-aero-3d-bleu',
    'headset' => 'casque-sans-fil-studio-elite-pro-anc',
    'mouse' => 'clavier-mecanique-logitech-mx-mechanical',
];

$showcaseSource = !empty($featuredProducts) ? $featuredProducts : $popularProducts;
usort($showcaseSource, static fn(array $a, array $b): int => ((int) $a['id']) <=> ((int) $b['id']));

$showcaseItems = [];
foreach (array_slice($showcaseSource, 0, 8) as $sp) {
    $catRaw = trim((string) ($sp['category_name'] ?? 'Élite'));
    $firstWord = preg_split('/[\s&]+/u', $catRaw)[0] ?? 'ÉLITE';
    $showcaseItems[] = [
        'id' => (int) $sp['id'],
        'name' => $sp['name'],
        'category' => $sp['category_name'] ?? 'Élite Business',
        'price' => format_price($sp['sale_price'] ?? $sp['price']),
        'image' => asset('images/' . ($sp['main_image'] ?? 'products/sneakers-3d.png')),
        'url' => route('product.show', ['slug' => $sp['slug']]),
        'shortWord' => mb_strtoupper($firstWord, 'UTF-8'),
    ];
}
$firstShow = $showcaseItems[0] ?? [
    'id' => 1,
    'name' => 'Élite Business',
    'category' => 'Élite Business',
    'price' => '0 FCFA',
    'image' => asset('images/products/sneakers-3d.png'),
    'url' => route('shop'),
    'shortWord' => 'ÉLITE',
];
?>

<!-- =========================================================================
     HERO PRINCIPAL — REPRODUCTION FIDÈLE DU DESIGN ÉLITE BUSINESS 3.0
     ========================================================================= -->
<section
    class="mockup-hero-bg relative overflow-hidden min-h-[620px] lg:min-h-[min(calc(100vh-78px),860px)] flex flex-col justify-between pt-10 pb-10 lg:pt-14 lg:pb-12">
    <!-- Faisceaux lumineux bleus diagonaux en arrière-plan -->
    <div class="mockup-beam absolute -top-24 right-[14%] w-[440px] h-[680px] pointer-events-none"></div>
    <div class="mockup-beam absolute top-1/4 left-[-8%] w-[360px] h-[520px] opacity-40 pointer-events-none"></div>

    <!-- Contenu principal 2 colonnes -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex-1 flex items-center relative z-10 py-6 lg:py-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-6 items-center w-full">

            <!-- COLONNE GAUCHE : Titre + 2 Boutons Pilules -->
            <div class="lg:col-span-5 space-y-6 text-center lg:text-left">
                <!-- Titre principal -->
                <h1
                    class="text-5xl sm:text-6xl lg:text-[4.25rem] xl:text-[4.75rem] font-black tracking-[-0.03em] leading-[1.03]">
                    <span class="block text-white">TECH &amp; STYLE</span>
                    <span class="block text-[#38a8ff]">au même endroit</span>
                </h1>

                <!-- 2 Boutons Pilules exacts -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                    <a href="<?= route('shop') ?>"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-bold text-sm shadow-[0_10px_30px_rgba(29,122,252,0.48)] hover:scale-105 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Découvrir la boutique</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <a href="#nouveautes"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[#071859]/50 hover:bg-white/15 border border-white/35 hover:border-white text-white font-bold text-sm backdrop-blur-md transition-all">
                        <svg class="w-4 h-4 text-sky-300" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Voir les nouveautés</span>
                    </a>
                </div>
            </div>

            <!-- COLONNE DROITE : SCÈNE PODIUM 3D UNIFIÉE STUDIO & HOTSPOTS INTERACTIFS -->
            <div class="lg:col-span-7 flex items-center justify-center relative pt-4 lg:pt-6">
                <div id="hero-podium-parallax"
                    class="relative w-full max-w-[780px] mx-auto transition-transform duration-300 ease-out">
                    <!-- Halo bleu atmosphérique fusionné -->
                    <div
                        class="absolute inset-x-8 top-4 bottom-8 rounded-full bg-[#1a73ff]/35 blur-[85px] pointer-events-none">
                    </div>

                    <!-- Rendu Studio 3D unifié 100% détouré sans fond (éclairage, reflets & ombres de contact cohérents) -->
                    <img src="<?= asset('images/hero-podium-3d.png') ?>"
                        alt="Vitrine 3D Élite Business — High-Tech, Sneakers, Audio & Lifestyle"
                        class="relative z-10 w-full h-auto object-contain select-none drop-shadow-[0_32px_48px_rgba(1,6,26,0.75)]">

                    <!-- Hotspots interactifs discrets sur les objets phares du podium -->
                    <a href="<?= route('product.show', ['slug' => $podiumSlugMap['laptop']]) ?>"
                        class="podium-hotspot hidden sm:block absolute left-[24%] top-[36%] z-20"
                        aria-label="Voir MacBook Pro">
                        <span
                            class="relative block w-3.5 h-3.5 rounded-full bg-sky-300/90 border-2 border-white shadow-[0_0_12px_#38bdf8] pin-pulse"></span>
                        <span
                            class="podium-tooltip absolute bottom-full left-1/2 mb-2 whitespace-nowrap px-3 py-1.5 rounded-xl bg-[#04113d]/95 border border-sky-400/40 text-white text-[11px] font-bold shadow-xl backdrop-blur-md">
                            MacBook Pro M3 &rarr;
                        </span>
                    </a>

                    <a href="<?= route('product.show', ['slug' => $podiumSlugMap['sneaker']]) ?>"
                        class="podium-hotspot hidden sm:block absolute left-[52%] top-[58%] z-20"
                        aria-label="Voir Sneakers 3D">
                        <span
                            class="relative block w-3.5 h-3.5 rounded-full bg-sky-300/90 border-2 border-white shadow-[0_0_12px_#38bdf8] pin-pulse"></span>
                        <span
                            class="podium-tooltip absolute bottom-full left-1/2 mb-2 whitespace-nowrap px-3 py-1.5 rounded-xl bg-[#04113d]/95 border border-sky-400/40 text-white text-[11px] font-bold shadow-xl backdrop-blur-md">
                            Sneakers Élite 3D &rarr;
                        </span>
                    </a>

                    <a href="<?= route('product.show', ['slug' => $podiumSlugMap['headset']]) ?>"
                        class="podium-hotspot hidden sm:block absolute right-[14%] top-[44%] z-20"
                        aria-label="Voir Casque Audio ANC">
                        <span
                            class="relative block w-3.5 h-3.5 rounded-full bg-sky-300/90 border-2 border-white shadow-[0_0_12px_#38bdf8] pin-pulse"></span>
                        <span
                            class="podium-tooltip absolute bottom-full left-1/2 mb-2 whitespace-nowrap px-3 py-1.5 rounded-xl bg-[#04113d]/95 border border-sky-400/40 text-white text-[11px] font-bold shadow-xl backdrop-blur-md">
                            Casque Studio ANC &rarr;
                        </span>
                    </a>

                    <a href="<?= route('product.show', ['slug' => $podiumSlugMap['mouse']]) ?>"
                        class="podium-hotspot hidden sm:block absolute left-[12%] top-[66%] z-20"
                        aria-label="Voir Accessoires Logitech">
                        <span
                            class="relative block w-3.5 h-3.5 rounded-full bg-sky-300/90 border-2 border-white shadow-[0_0_12px_#38bdf8] pin-pulse"></span>
                        <span
                            class="podium-tooltip absolute bottom-full left-1/2 mb-2 whitespace-nowrap px-3 py-1.5 rounded-xl bg-[#04113d]/95 border border-sky-400/40 text-white text-[11px] font-bold shadow-xl backdrop-blur-md">
                            Accessoires Logitech &rarr;
                        </span>
                    </a>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const podium = document.getElementById('hero-podium-parallax');
                    const hero = podium?.closest('section');
                    if (!podium || !hero) return;
                    hero.addEventListener('mousemove', (e) => {
                        const r = hero.getBoundingClientRect();
                        const px = ((e.clientX - r.left) / r.width) - 0.5;
                        const py = ((e.clientY - r.top) / r.height) - 0.5;
                        podium.style.transform = `perspective(1200px) rotateY(${(px * 6).toFixed(2)}deg) rotateX(${(-py * 4).toFixed(2)}deg) translate3d(${(px * 10).toFixed(1)}px, ${(py * 6).toFixed(1)}px, 0)`;
                    });
                    hero.addEventListener('mouseleave', () => {
                        podium.style.transform = 'perspective(1200px) rotateY(0deg) rotateX(0deg) translate3d(0,0,0)';
                    });
                });
            </script>

        </div>
    </div>

    <!-- BARRE DE RÉASSURANCE EN VERRE ARRONDI (EXACTEMENT COMME LE BAS DU MOCKUP) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 mt-6 lg:mt-4">
        <div
            class="rounded-[1.75rem] bg-[#061860]/55 border border-sky-400/25 backdrop-blur-xl px-6 py-5 shadow-[0_14px_40px_rgba(2,8,38,0.45)]">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 items-center">
                <!-- 1. Livraison rapide -->
                <div class="flex items-center gap-3.5 lg:justify-center">
                    <svg class="w-8 h-8 text-white shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                    <div class="leading-snug">
                        <div class="text-xs sm:text-[13px] font-bold text-white">Livraison rapide</div>
                        <div class="text-[11px] text-blue-200/80">partout au Sénégal</div>
                    </div>
                </div>

                <!-- 2. Paiement sécurisé -->
                <a href="<?= wave_payment_url() ?>" target="_blank" rel="noopener"
                    class="flex items-center gap-3.5 lg:justify-center group">
                    <svg class="w-8 h-8 text-white group-hover:text-sky-300 transition-colors shrink-0" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <div class="leading-snug">
                        <div
                            class="text-xs sm:text-[13px] font-bold text-white group-hover:text-sky-300 transition-colors">
                            Paiement sécurisé</div>
                        <div class="text-[11px] text-blue-200/80">100% fiable (Wave 0% frais)</div>
                    </div>
                </a>

                <!-- 3. Service client -->
                <a href="<?= whatsapp_url('Bonjour Élite Business, j\'ai besoin d\'un renseignement') ?>"
                    target="_blank" rel="noopener" class="flex items-center gap-3.5 lg:justify-center group">
                    <svg class="w-8 h-8 text-white group-hover:text-sky-300 transition-colors shrink-0" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <div class="leading-snug">
                        <div
                            class="text-xs sm:text-[13px] font-bold text-white group-hover:text-sky-300 transition-colors">
                            Service client</div>
                        <div class="text-[11px] text-blue-200/80">à votre écoute 6j/7</div>
                    </div>
                </a>

                <!-- 4. Meilleures offres -->
                <a href="#promotions" class="flex items-center gap-3.5 lg:justify-center group">
                    <svg class="w-8 h-8 text-white group-hover:text-sky-300 transition-colors shrink-0" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <div class="leading-snug">
                        <div
                            class="text-xs sm:text-[13px] font-bold text-white group-hover:text-sky-300 transition-colors">
                            Meilleures offres</div>
                        <div class="text-[11px] text-blue-200/80">toute l'année</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     STUDIO SHOWROOM 3D INTERACTIF (DÔME ROYAL COBALT & PODIUM LUMINEUX)
     ========================================================================= -->
<section id="light-studio-showroom"
    data-items="<?= e(json_encode($showcaseItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>"
    class="elite-studio-dome relative overflow-hidden py-16 lg:py-20 text-white border-t border-sky-400/15">

    <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none overflow-hidden">
        <span id="studio-bg-word"
              style="color: rgba(125, 211, 252, 0.06);"
              class="text-[20vw] lg:text-[14rem] font-black tracking-[-0.06em] text-sky-300/[0.06] leading-none whitespace-nowrap">
            <?= e($firstShow['shortWord']) ?>
        </span>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-4">
            <span class="text-[11px] font-extrabold uppercase tracking-[0.25em] text-sky-400">Showroom 3D
                Interactif</span>
            <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight mt-1">Inspectez nos articles phares.
            </h2>
        </div>

        <div class="relative flex items-center justify-center my-6">
            <button type="button" id="studio-prev-btn" aria-label="Précédent"
                class="w-11 h-11 rounded-full bg-white/10 hover:bg-[#1e82ff] text-white border border-white/15 hover:border-sky-300/60 backdrop-blur-md shadow-lg flex items-center justify-center transition-all cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <div class="flex-1 flex flex-col items-center justify-center px-4 relative">
                <!-- Halo lumineux studio derrière l'objet -->
                <div
                    class="absolute w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-[#1d7afc]/25 blur-[80px] pointer-events-none">
                </div>
                <img id="studio-main-img" src="<?= $firstShow['image'] ?>" alt="<?= e($firstShow['name']) ?>"
                    class="studio-floating-3d relative z-10 w-72 h-72 sm:w-80 sm:h-80 lg:w-[23rem] lg:h-[23rem] object-contain select-none">
                <!-- Halo au sol & ombre de contact réaliste -->
                <div class="relative -mt-4 flex flex-col items-center pointer-events-none">
                    <div class="w-56 sm:w-72 h-6 rounded-full studio-ground-shadow blur-[5px] relative z-10"></div>
                    <div class="w-72 sm:w-96 h-9 -mt-3 rounded-full studio-pedestal-ring blur-[2px] opacity-80"></div>
                </div>
            </div>

            <button type="button" id="studio-next-btn" aria-label="Suivant"
                class="w-11 h-11 rounded-full bg-white/10 hover:bg-[#1e82ff] text-white border border-white/15 hover:border-sky-300/60 backdrop-blur-md shadow-lg flex items-center justify-center transition-all cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4 text-center sm:text-left">
            <div>
                <h3 id="studio-item-title" class="text-base sm:text-lg font-black text-white">
                    <?= e($firstShow['name']) ?>
                </h3>
                <span id="studio-item-price"
                    class="text-sm font-mono font-extrabold text-[#38a8ff]"><?= e($firstShow['price']) ?></span>
            </div>
            <div class="flex items-center gap-2.5">
                <a id="studio-item-link" href="<?= $firstShow['url'] ?>"
                    class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-bold text-xs shadow-lg shadow-blue-900/40 transition-all">
                    Voir l'article &nearr;
                </a>
                <button type="button" id="studio-item-cart" data-product-id="<?= $firstShow['id'] ?>"
                    class="btn-add-cart px-5 py-2.5 rounded-full bg-white/10 hover:bg-white text-white hover:text-[#04124a] border border-white/25 font-bold text-xs backdrop-blur-md transition-all cursor-pointer">
                    + Ajouter au panier
                </button>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================================
     NOUVEAUTÉS & ARTICLES 3D SANS FOND
     ========================================================================= -->
<section id="nouveautes" class="py-14 bg-[#030926] border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10 gap-4">
            <div>
                <span class="text-sky-400 text-xs font-bold uppercase tracking-widest">Sélection Phare</span>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Nouveautés &amp; Articles 3D</h2>
                <p class="text-xs text-slate-400 mt-1">Découvrez nos dernières nouveautés disponibles en stock à Dakar.</p>
            </div>
            <a href="<?= route('shop', ['sort' => 'newest']) ?>"
                class="text-sm text-sky-400 hover:text-sky-300 font-semibold">Voir tout &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($popularProducts as $product): ?>
                <?php include BASE_PATH . '/app/Views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================================
     PROMOTIONS DU MOMENT
     ========================================================================= -->
<?php if (!empty($promoProducts)): ?>
    <section id="promotions" class="py-16 bg-[#030926] border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-10 gap-4">
                <div>
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/15 border border-rose-500/30 text-rose-400 text-[11px] font-bold uppercase tracking-wider">
                        Meilleures Offres
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-2">Promotions du Moment</h2>
                </div>
                <a href="<?= route('shop') ?>" class="text-sm text-sky-400 hover:text-sky-300 font-semibold">Toutes les
                    offres &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($promoProducts as $product): ?>
                    <?php include BASE_PATH . '/app/Views/partials/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- =========================================================================
     ATELIER CUSTOMISATION & DESIGNS PC
     ========================================================================= -->
<?php if (!empty($customDesigns)): ?>
    <section id="customisation" class="py-16 bg-[#030926] border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 text-[11px] font-bold uppercase tracking-wider">
                        Atelier Dakar
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-2">Customisation &amp; Designs PC</h2>
                    <p class="text-xs text-slate-400 mt-1">Skins vinyle haute résistance et créations sur-mesure posés par notre atelier.</p>
                </div>
                <a href="<?= route('custom') ?>" class="text-sm text-sky-400 hover:text-sky-300 font-semibold whitespace-nowrap">
                    Voir tous les designs &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($customDesigns as $design): ?>
                    <?php
                        $rawImg = (string) ($design['image'] ?? '');
                        $designImg = str_starts_with($rawImg, 'uploads/')
                            ? url($rawImg)
                            : (str_starts_with($rawImg, 'custom/') ? asset('images/' . $rawImg) : asset($rawImg));
                    ?>
                    <a href="<?= route('custom') ?>"
                       class="group glass-panel rounded-3xl overflow-hidden border border-sky-400/15 hover:border-sky-400/60 transition-all duration-300 hover:shadow-[0_18px_40px_rgba(14,165,233,0.2)] flex flex-col">
                        <div class="relative aspect-video overflow-hidden bg-[#070f28]">
                            <img src="<?= $designImg ?>"
                                 alt="<?= e($design['title']) ?>"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <?php if (!empty($design['price'])): ?>
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#04113d]/90 border border-sky-400/40 text-sky-300 text-[11px] font-extrabold backdrop-blur-md">
                                    <?= format_price($design['price']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between gap-2">
                            <div>
                                <h3 class="text-base font-extrabold text-white group-hover:text-sky-300 transition-colors">
                                    <?= e($design['title']) ?>
                                </h3>
                                <?php if (!empty($design['description'])): ?>
                                    <p class="text-xs text-slate-400 mt-1 line-clamp-2"><?= e($design['description']) ?></p>
                                <?php endif; ?>
                            </div>
                            <span class="text-xs font-bold text-sky-400 inline-flex items-center gap-1 pt-2">
                                Personnaliser mon PC &rarr;
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- =========================================================================
     BANNIÈRE WHATSAPP & COMMANDE RAPIDE
     ========================================================================= -->
<section class="py-14 bg-[#030926]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            class="mockup-hero-bg relative rounded-[2rem] overflow-hidden p-8 sm:p-12 border border-sky-400/30 shadow-2xl">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business"
                            class="w-12 h-12 rounded-full ring-2 ring-white/40">
                        <span class="text-xs font-extrabold uppercase tracking-widest text-sky-200">Élite Business •
                            Boutique 3.0 Dakar</span>
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-black text-white leading-tight">
                        Besoin d'un conseil ? Commandez directement sur WhatsApp.
                    </h2>
                    <p class="text-sm text-blue-100/80 max-w-2xl leading-relaxed">
                        Notre équipe est à votre écoute 6j/7 au <strong>+221 77 473 14 93</strong> et en boutique à Keur
                        Massar, cité Ucad 1. Paiement sécurisé Wave sans frais.
                    </p>
                </div>
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="<?= whatsapp_url('Bonjour Élite Business, je souhaite commander un article') ?>"
                        target="_blank" rel="noopener"
                        class="px-6 py-4 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-sm text-center shadow-xl transition-all hover:scale-105">
                        Discuter sur WhatsApp
                    </a>
                    <a href="<?= route('shop') ?>"
                        class="px-6 py-4 rounded-full bg-white text-[#04124a] hover:bg-sky-100 font-extrabold text-sm text-center transition-all">
                        Explorer toute la boutique
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php \App\Core\View::stop(); ?>