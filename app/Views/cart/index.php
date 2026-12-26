<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-white mb-8">Votre Panier</h1>

    <?php if (empty($summary['items'])): ?>
        <div class="glass-panel p-16 rounded-3xl text-center space-y-4">
            <div class="w-20 h-20 mx-auto rounded-full bg-white/5 flex items-center justify-center text-gray-500">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-white">Votre panier est actuellement vide</h2>
            <p class="text-sm text-gray-400 max-w-sm mx-auto">Parcourez nos offres exceptionnelles et ajoutez les meilleurs équipements à votre commande.</p>
            <a href="<?= route('shop') ?>" class="inline-block mt-4 px-8 py-3 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold text-sm transition-all shadow-lg shadow-gold-500/20">
                Découvrir la boutique
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Items Table -->
            <div class="lg:col-span-8 glass-panel p-6 rounded-3xl">
                <div class="divide-y divide-white/5">
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="py-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4 w-full sm:w-auto">
                                <img src="<?= asset('images/' . ($item['main_image'] ?? 'products/sneakers-3d.png')) ?>" 
                                     alt="<?= e($item['product_name']) ?>" 
                                     class="w-20 h-20 rounded-xl bg-[#141722] object-contain p-2 border border-white/5 shrink-0">
                                <div>
                                    <h3 class="font-bold text-white text-sm"><?= e($item['product_name']) ?></h3>
                                    <?php if (!empty($item['variant_name'])): ?>
                                        <p class="text-xs text-gold-400 mt-0.5"><?= e($item['variant_name']) ?></p>
                                    <?php endif; ?>
                                    <div class="text-sm font-semibold text-gray-300 mt-1 sm:hidden">
                                        <?= format_price($item['price']) ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Qty & Price -->
                            <div class="flex items-center justify-between sm:justify-end gap-6 w-full sm:w-auto">
                                <div class="hidden sm:block text-sm font-semibold text-white">
                                    <?= format_price($item['price']) ?>
                                </div>

                                <div class="flex items-center border border-white/10 rounded-full bg-[#141722] px-2 py-1">
                                    <button type="button" class="btn-cart-qty px-2 text-gray-400 hover:text-white" data-item-id="<?= $item['id'] ?>" data-qty="<?= max(1, $item['quantity'] - 1) ?>">-</button>
                                    <span class="px-2 text-xs font-bold text-white"><?= $item['quantity'] ?></span>
                                    <button type="button" class="btn-cart-qty px-2 text-gray-400 hover:text-white" data-item-id="<?= $item['id'] ?>" data-qty="<?= $item['quantity'] + 1 ?>">+</button>
                                </div>

                                <div class="text-sm font-extrabold text-gold-400 min-w-24 text-right">
                                    <?= format_price($item['price'] * $item['quantity']) ?>
                                </div>

                                <button type="button" class="btn-cart-remove text-gray-500 hover:text-rose-400 p-2 transition-colors" data-item-id="<?= $item['id'] ?>" title="Retirer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Summary & Coupon Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <div class="glass-panel p-6 rounded-3xl space-y-6">
                    <h2 class="font-bold text-white text-lg border-b border-white/10 pb-4">Résumé de la commande</h2>

                    <!-- Coupon Input -->
                    <form id="coupon-form" class="space-y-2">
                        <label class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Code Promo :</label>
                        <div class="flex gap-2">
                            <input type="text" id="coupon-code-input" value="<?= e($summary['coupon_code'] ?? '') ?>" placeholder="Ex: WELCOME10" class="flex-1 bg-[#12141c] text-white px-3 py-2 text-xs rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none uppercase">
                            <button type="submit" class="bg-white/10 hover:bg-gold-500 hover:text-black text-white text-xs font-bold px-4 rounded-xl transition-colors">
                                Valider
                            </button>
                        </div>
                    </form>

                    <!-- Breakdown -->
                    <div class="space-y-3 text-sm pt-2">
                        <div class="flex justify-between text-gray-400">
                            <span>Sous-total articles</span>
                            <span class="text-white font-medium"><?= format_price($summary['subtotal']) ?></span>
                        </div>

                        <?php if ($summary['discount'] > 0): ?>
                            <div class="flex justify-between text-emerald-400">
                                <span>Réduction coupon (<?= e($summary['coupon_code']) ?>)</span>
                                <span>-<?= format_price($summary['discount']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="flex justify-between text-gray-400">
                            <span>Frais de livraison</span>
                            <span class="text-xs text-gray-500">Calculés à l'étape suivante</span>
                        </div>

                        <div class="pt-4 border-t border-white/10 flex justify-between items-baseline">
                            <span class="font-bold text-white text-base">Total Estimé</span>
                            <span class="text-2xl font-black text-gold-400"><?= format_price($summary['total']) ?></span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <a href="<?= route('checkout') ?>" class="block w-full py-4 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-extrabold text-center text-sm shadow-xl shadow-gold-500/20 transition-all hover:scale-102">
                        Passer à la caisse
                    </a>

                    <div class="text-[11px] text-gray-500 text-center flex items-center justify-center gap-2">
                        <svg class="w-3.5 h-3.5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        Transactions 100% sécurisées avec Wave & Orange Money
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>

<?php \App\Core\View::stop(); ?>
