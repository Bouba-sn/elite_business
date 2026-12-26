<?php
/** @var array $product */
$discountPercent = 0;
if (!empty($product['sale_price']) && $product['price'] > 0) {
    $discountPercent = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
}
?>
<div class="scene-3d-wrapper h-full">
    <div class="card-3d glass-panel rounded-3xl overflow-hidden flex flex-col justify-between h-full border border-sky-400/15 hover:border-sky-400/60 hover:shadow-[0_18px_44px_rgba(14,165,233,0.22)] transition-all duration-300 group shadow-xl relative">
        <!-- Filet lumineux spéculaire en haut de carte -->
        <div class="absolute inset-x-6 top-0 h-px bg-gradient-to-r from-transparent via-sky-300/55 to-transparent pointer-events-none z-20"></div>
        <div class="card-3d-sheen"></div>

        <!-- 3D Studio Stage Image Box (Seamless Volumetric Royal-Blue Dome + Grounded Contact Shadow) -->
        <div class="studio-card-stage relative overflow-hidden aspect-square flex items-center justify-center px-3 pt-7 pb-4">
            <!-- Soft Royal-Blue & Cyan Rim Light Dome -->
            <div class="absolute inset-x-4 top-4 bottom-8 rounded-full bg-[#2490ff]/24 blur-2xl pointer-events-none transition-opacity duration-300 group-hover:opacity-100 opacity-85"></div>
            <div class="absolute inset-x-12 top-10 bottom-14 rounded-full bg-sky-300/15 blur-xl pointer-events-none transition-opacity duration-300 group-hover:opacity-100 opacity-65"></div>
            <!-- Studio Pedestal Reflection & Grounded Elliptical Contact Shadow -->
            <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 w-[66%] h-4 rounded-full studio-contact-shadow blur-[4px] pointer-events-none transition-transform duration-300 group-hover:scale-90"></div>
            <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-[72%] h-5 rounded-full pedestal-glow blur-md opacity-70 pointer-events-none"></div>

            <!-- Badges -->
            <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 z-10">
                <?php if ($discountPercent > 0): ?>
                    <span class="bg-rose-500 text-white font-extrabold text-[10px] uppercase px-2.5 py-0.5 rounded-full shadow-md">
                        -<?= $discountPercent ?>%
                    </span>
                <?php endif; ?>
                <?php if (!empty($product['is_featured'])): ?>
                    <span class="bg-gradient-to-r from-sky-400 to-blue-600 text-white font-extrabold text-[10px] uppercase px-2.5 py-0.5 rounded-full shadow-md">
                        3D Top Choix
                    </span>
                <?php endif; ?>
            </div>

            <!-- Wishlist & 3D Badge -->
            <div class="absolute top-2.5 right-2.5 z-10 flex items-center gap-1.5">
                <span class="px-2 py-0.5 rounded-full bg-sky-500/20 border border-sky-400/35 text-sky-300 text-[9px] font-black tracking-wider backdrop-blur-md">
                    3D
                </span>
                <button type="button"
                        class="w-8 h-8 rounded-full bg-black/45 backdrop-blur-md text-slate-300 hover:text-rose-400 flex items-center justify-center transition-colors btn-wishlist-toggle"
                        data-product-id="<?= $product['id'] ?>" title="Ajouter aux favoris">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </button>
            </div>

            <a href="<?= route('product.show', ['slug' => $product['slug']]) ?>" class="w-full h-full flex items-center justify-center relative z-[2]">
                <img src="<?= asset('images/' . ($product['main_image'] ?? 'products/sneakers-3d.png')) ?>"
                     alt="<?= e($product['name']) ?>"
                     class="card-3d-float w-[95%] h-[95%] object-contain select-none"
                     loading="lazy">
            </a>
        </div>

        <!-- Product Info -->
        <div class="p-5 flex-1 flex flex-col justify-between space-y-3 relative z-10">
            <div>
                <div class="text-[11px] font-semibold text-sky-400/90 uppercase tracking-wider mb-1">
                    <?= e($product['category_name'] ?? 'Élite Business') ?>
                </div>

                <a href="<?= route('product.show', ['slug' => $product['slug']]) ?>" class="block font-bold text-sm text-white group-hover:text-sky-300 transition-colors line-clamp-2 leading-snug">
                    <?= e($product['name']) ?>
                </a>
            </div>

            <!-- Pricing & Quick Add -->
            <div class="pt-3 border-t border-white/5 flex items-end justify-between gap-2">
                <div>
                    <?php if (!empty($product['sale_price'])): ?>
                        <span class="block text-[11px] text-slate-500 line-through"><?= format_price($product['price']) ?></span>
                        <span class="text-base font-extrabold text-sky-400"><?= format_price($product['sale_price']) ?></span>
                    <?php else: ?>
                        <span class="text-base font-extrabold text-white"><?= format_price($product['price']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="button"
                        class="btn-add-cart w-10 h-10 rounded-2xl bg-sky-500/15 border border-sky-400/30 hover:bg-gradient-to-r hover:from-sky-500 hover:to-blue-600 text-sky-300 hover:text-white flex items-center justify-center transition-all shadow-md hover:shadow-sky-500/30 active:scale-95"
                        data-product-id="<?= $product['id'] ?>" title="Ajouter au panier">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
        </div>
    </div>
</div>
