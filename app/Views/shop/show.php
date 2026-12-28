<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <div class="text-xs text-slate-500 mb-6">
        <a href="<?= route('home') ?>" class="hover:text-sky-400">Accueil</a> &gt;
        <a href="<?= route('shop') ?>" class="hover:text-sky-400">Boutique</a> &gt;
        <a href="<?= route('category.show', ['slug' => $product['category_slug']]) ?>" class="hover:text-sky-400"><?= e($product['category_name']) ?></a> &gt;
        <span class="text-slate-300"><?= e($product['name']) ?></span>
    </div>

    <!-- Product Main Card -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 glass-panel p-6 sm:p-10 rounded-3xl border border-sky-500/15">

        <!-- Left: HD Photo Gallery + Interactive 3D 360° Viewer -->
        <div class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-sky-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                    Présentation Studio & 3D
                </span>
                <button type="button" id="btn-toggle-3d-view"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/></svg>
                    <span>Vue 3D 360°</span>
                </button>
            </div>

            <!-- 2D HD Studio View -->
            <div id="product-2d-stage" class="scene-3d-wrapper">
                <div class="card-3d aspect-square bg-gradient-to-b from-[#0f1930] to-[#080d1a] rounded-3xl overflow-hidden p-8 flex items-center justify-center border border-sky-400/20 relative">
                    <div class="card-3d-sheen"></div>
                    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 w-3/4 h-10 rounded-full pedestal-glow blur-lg pointer-events-none"></div>
                    <img id="main-product-img"
                         src="<?= asset('images/' . ($product['main_image'] ?? 'products/sneakers-3d.png')) ?>"
                         alt="<?= e($product['name']) ?>"
                         class="card-3d-float max-h-full max-w-full object-contain relative z-[2]">
                </div>
            </div>

            <!-- Live Interactive Three.js 3D Stage -->
            <div id="product-3d-stage"
                 data-image="<?= asset('images/' . ($product['main_image'] ?? 'products/sneakers-3d.png')) ?>"
                 class="hidden aspect-square rounded-3xl bg-[radial-gradient(circle_at_50%_40%,rgba(14,165,233,0.22),rgba(6,9,17,0.96)_72%)] border border-sky-400/35 overflow-hidden relative">
            </div>

            <!-- 3D Viewer Controls -->
            <div id="product-3d-controls" class="hidden flex items-center justify-between gap-2 p-2.5 rounded-2xl bg-[#0a1020] border border-sky-500/20 text-xs">
                <span class="text-slate-400 pl-2">Glissez pour tourner l'article en 3D</span>
                <div class="flex items-center gap-1.5">
                    <button type="button" id="btn-3d-zoom-in" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-sky-500/20 text-white font-bold" title="Zoomer">+</button>
                    <button type="button" id="btn-3d-zoom-out" class="px-2.5 py-1.5 rounded-lg bg-white/5 hover:bg-sky-500/20 text-white font-bold" title="Dézoomer">-</button>
                    <button type="button" id="btn-3d-spin" class="px-3 py-1.5 rounded-lg bg-sky-500 text-white font-semibold" title="Rotation auto">Auto</button>
                    <button type="button" id="btn-3d-reset" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 text-slate-300 font-semibold">Reset</button>
                </div>
            </div>

            <?php
            $galleryImages = [];
            $seenPaths = [];
            if (!empty($product['main_image'])) {
                $galleryImages[] = ['path' => $product['main_image'], 'alt_text' => $product['name']];
                $seenPaths[$product['main_image']] = true;
            }
            foreach ($product['images'] ?? [] as $img) {
                $p = (string) ($img['path'] ?? '');
                if ($p !== '' && !isset($seenPaths[$p])) {
                    $galleryImages[] = $img;
                    $seenPaths[$p] = true;
                }
            }
            ?>
            <?php if (count($galleryImages) > 1): ?>
                <div class="flex gap-3 overflow-x-auto pb-2" id="product-thumbs">
                    <?php foreach ($galleryImages as $idx => $img): ?>
                        <?php $thumbUrl = asset('images/' . $img['path']); ?>
                        <button type="button"
                                data-thumb-url="<?= e($thumbUrl) ?>"
                                class="product-thumb-btn w-20 h-20 rounded-2xl bg-[#0d1527] border p-1.5 flex items-center justify-center shrink-0 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-400 <?= $idx === 0 ? 'border-sky-400 ring-2 ring-sky-400/35' : 'border-white/10 hover:border-sky-400/60 opacity-75 hover:opacity-100' ?>">
                            <img src="<?= $thumbUrl ?>" alt="<?= e($img['alt_text'] ?? $product['name']) ?>" class="max-h-full max-w-full object-contain rounded-lg">
                        </button>
                    <?php endforeach; ?>
                </div>
                <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const mainImg = document.getElementById('main-product-img');
                    const stage3d = document.getElementById('product-3d-stage');
                    const thumbs = document.querySelectorAll('.product-thumb-btn');
                    thumbs.forEach((btn) => {
                        btn.addEventListener('click', () => {
                            const url = btn.dataset.thumbUrl;
                            if (mainImg && url) mainImg.src = url;
                            if (stage3d && url) stage3d.dataset.image = url;
                            thumbs.forEach((b) => {
                                b.classList.remove('border-sky-400', 'ring-2', 'ring-sky-400/35');
                                b.classList.add('border-white/10', 'opacity-75');
                            });
                            btn.classList.add('border-sky-400', 'ring-2', 'ring-sky-400/35');
                            btn.classList.remove('border-white/10', 'opacity-75');
                        });
                    });
                });
                </script>
            <?php endif; ?>
        </div>

        <!-- Right: Purchase Options & Specs -->
        <div class="lg:col-span-6 space-y-6 flex flex-col justify-between">
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-sky-300 bg-sky-500/15 px-3 py-1 rounded-full border border-sky-400/25">
                        <?= e($product['brand_name'] ?? 'Élite Business') ?>
                    </span>
                    <span class="text-xs text-slate-500 font-mono">Réf : <?= e($product['sku']) ?></span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-white leading-tight">
                    <?= e($product['name']) ?>
                </h1>

                <!-- Rating & Stock -->
                <div class="flex items-center gap-3 text-sm">
                    <div class="flex text-sky-400">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <?php endfor; ?>
                    </div>
                    <span class="text-slate-400 text-xs">(<?= $product['reviews_count'] ?> avis vérifiés)</span>
                    <span class="text-white/20">|</span>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-emerald-400 font-semibold text-xs flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            En Stock (<?= (int) $product['stock'] ?>)
                        </span>
                    <?php else: ?>
                        <span class="text-rose-400 font-semibold text-xs flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                            Rupture de Stock
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Price Box -->
                <div class="p-5 bg-[#0b1224] rounded-2xl border border-sky-500/20 space-y-1">
                    <?php if (!empty($product['sale_price'])): ?>
                        <div class="text-sm text-slate-500 line-through">
                            <?= format_price($product['price']) ?>
                        </div>
                        <div class="text-3xl font-black text-sky-400">
                            <?= format_price($product['sale_price']) ?>
                        </div>
                    <?php else: ?>
                        <div class="text-3xl font-black text-white">
                            <?= format_price($product['price']) ?>
                        </div>
                    <?php endif; ?>
                    <p class="text-[11px] text-slate-400">Prix TTC en Francs CFA (XOF) • Paiement Wave 0% frais ou à la livraison</p>
                </div>

                <!-- Short summary -->
                <p class="text-sm text-slate-300 leading-relaxed">
                    <?= nl2br(e($product['short_description'])) ?>
                </p>

                <?php if (!empty($product['variants'])): ?>
                    <div class="space-y-2 pt-2">
                        <label class="text-xs font-semibold uppercase tracking-wider text-slate-400">Options :</label>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($product['variants'] as $v): ?>
                                <button type="button" class="px-3 py-1.5 rounded-lg border border-white/10 hover:border-sky-400 text-xs font-medium text-slate-200">
                                    <?= e($v['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3 pt-6 border-t border-white/10">
                <div class="flex items-center gap-4">
                    <div class="flex items-center border border-white/10 rounded-full bg-[#0b1224] px-3 py-1.5">
                        <button type="button" onclick="let q=document.getElementById('buy-qty'); q.value = Math.max(1, parseInt(q.value)-1);" class="text-slate-400 hover:text-white px-2 font-bold">-</button>
                        <input type="number" id="buy-qty" value="1" min="1" class="w-12 bg-transparent text-center text-white font-bold text-sm focus:outline-none">
                        <button type="button" onclick="let q=document.getElementById('buy-qty'); q.value = parseInt(q.value)+1;" class="text-slate-400 hover:text-white px-2 font-bold">+</button>
                    </div>

                    <button type="button"
                            id="btn-add-detail"
                            data-product-id="<?= $product['id'] ?>"
                            class="flex-1 py-3.5 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold text-sm shadow-xl shadow-sky-500/25 transition-all hover:scale-102 flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Ajouter au panier
                    </button>
                </div>

                <!-- WhatsApp Fast Order CTA -->
                <a href="<?= whatsapp_url('Bonjour Élite Business, je souhaite commander immédiatement : ' . $product['name']) ?>"
                   target="_blank" rel="noopener"
                   class="w-full py-3 rounded-full bg-[#25D366]/15 border border-[#25D366]/40 hover:bg-[#25D366] text-[#25D366] hover:text-white font-bold text-xs transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Commander directement via WhatsApp
                </a>
            </div>
        </div>
    </div>

    <!-- Long Description -->
    <div class="mt-12 glass-panel p-8 rounded-3xl space-y-6">
        <h2 class="text-xl font-bold text-white border-b border-white/10 pb-4">Description Détaillée & Caractéristiques</h2>
        <div class="text-sm text-slate-300 leading-relaxed space-y-4">
            <?= nl2br(e($product['description'] ?? $product['short_description'])) ?>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <div class="mt-16 space-y-6">
            <h2 class="text-2xl font-black text-white">Articles Similaires Recommandés</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($relatedProducts as $product): ?>
                    <?php include BASE_PATH . '/app/Views/partials/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php \App\Core\View::stop(); ?>
