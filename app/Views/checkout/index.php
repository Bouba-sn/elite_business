<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold text-white mb-8">Finaliser votre commande</h1>

    <form id="checkout-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <?= csrf_field() ?>

        <!-- Customer & Shipping Form -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Step 1: Client Info -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-4">
                <h2 class="text-lg font-bold text-white flex items-center gap-2 border-b border-white/10 pb-3">
                    <span class="w-6 h-6 rounded-full bg-gold-400 text-black flex items-center justify-center text-xs font-bold">1</span>
                    Vos Coordonnées
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Prénom *</label>
                        <input type="text" name="firstname" value="<?= e($user['firstname'] ?? '') ?>" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Nom *</label>
                        <input type="text" name="lastname" value="<?= e($user['lastname'] ?? '') ?>" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Téléphone (WhatsApp de préférence) *</label>
                        <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="+221 77..." required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Email *</label>
                        <input type="email" name="email" value="<?= e($user['email'] ?? '') ?>" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                </div>
            </div>

            <!-- Step 2: Shipping Zone & Address -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-4">
                <h2 class="text-lg font-bold text-white flex items-center gap-2 border-b border-white/10 pb-3">
                    <span class="w-6 h-6 rounded-full bg-gold-400 text-black flex items-center justify-center text-xs font-bold">2</span>
                    Zone & Adresse de Livraison
                </h2>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-2">Sélectionnez votre zone de livraison au Sénégal *</label>
                    <div class="space-y-2">
                        <?php foreach ($zones as $i => $z): ?>
                            <label class="flex items-center justify-between p-3.5 rounded-xl bg-[#12141c] border border-white/10 hover:border-gold-400/50 cursor-pointer transition-colors">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="shipping_zone_id" value="<?= $z['id'] ?>" data-fee="<?= $z['fee'] ?>" <?= $i === 0 ? 'checked' : '' ?> class="shipping-zone-radio text-gold-500 focus:ring-gold-400">
                                    <div>
                                        <div class="font-bold text-white text-sm"><?= e($z['name']) ?></div>
                                        <div class="text-xs text-gray-500"><?= e($z['estimated_delivery']) ?></div>
                                    </div>
                                </div>
                                <div class="font-extrabold text-gold-400 text-sm">
                                    <?= format_price($z['fee']) ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Ville / Commune *</label>
                        <input type="text" name="shipping_city" placeholder="Ex: Dakar, Almadies, Thiès..." required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Adresse exacte / Repères *</label>
                        <input type="text" name="shipping_address" placeholder="Rue, n° de porte, bâtiment, repère..." required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                </div>
            </div>

            <!-- Step 3: Payment Method - Wave Exclusif -->
            <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-4">
                <div class="flex items-center justify-between border-b border-white/10 pb-3">
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-gold-400 text-black flex items-center justify-center text-xs font-bold">3</span>
                        Mode de Paiement
                    </h2>
                    <span class="text-xs bg-blue-500/10 text-blue-400 border border-blue-500/30 px-2.5 py-1 rounded-full font-semibold">
                        Wave Exclusif
                    </span>
                </div>

                <input type="hidden" name="payment_method" value="wave">

                <div class="p-5 rounded-2xl bg-gradient-to-r from-[#0d1726] to-[#12141c] border-2 border-blue-500/40 relative overflow-hidden">
                    <div class="flex items-start gap-4">
                        <div class="h-12 px-3 rounded-2xl bg-white border border-gray-100 flex items-center justify-center shrink-0 shadow-lg shadow-blue-500/10">
                            <!-- Mobile Payment Official Wave Logo -->
                            <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave Officiel" class="h-6 w-auto object-contain">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-white text-base">Wave Mobile Money</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500 text-white">0% Frais</span>
                            </div>
                            <p class="text-xs text-gray-300 mt-1 leading-relaxed">
                                Réglez directement et en toute sécurité via l'application <strong class="text-white">Wave</strong> sans aucun frais supplémentaire.
                            </p>
                            <div class="mt-2.5 flex items-center gap-2 text-[11px] text-blue-300 font-medium">
                                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Paiement marchand officiel Wave sécurisé. Le lien direct de règlement vous sera proposé dès validation.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Order Review & Final Submit -->
        <div class="lg:col-span-5">
            <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-6 sticky top-28">
                <h2 class="font-bold text-white text-lg border-b border-white/10 pb-4">Récapitulatif de votre commande</h2>

                <!-- Items mini preview -->
                <div class="max-h-60 overflow-y-auto space-y-3 pr-2">
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="<?= asset('images/' . ($item['main_image'] ?? 'products/sneakers-3d.png')) ?>" 
                                     alt="<?= e($item['product_name']) ?>" 
                                     class="w-9 h-9 rounded-lg bg-[#141722] object-contain p-1 border border-white/5 shrink-0">
                                <div class="min-w-0">
                                    <div class="text-gray-200 line-clamp-1 font-medium"><?= e($item['product_name']) ?></div>
                                    <div class="text-gold-400 font-bold text-[11px]"><?= $item['quantity'] ?>x <?= format_price($item['price']) ?></div>
                                </div>
                            </div>
                            <span class="text-white font-semibold shrink-0"><?= format_price($item['price'] * $item['quantity']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Price math -->
                <div class="pt-4 border-t border-white/10 space-y-2.5 text-sm">
                    <div class="flex justify-between text-gray-400">
                        <span>Sous-total articles</span>
                        <span class="text-white font-medium" id="co-subtotal" data-val="<?= $summary['subtotal'] ?>"><?= format_price($summary['subtotal']) ?></span>
                    </div>

                    <?php if ($summary['discount'] > 0): ?>
                        <div class="flex justify-between text-emerald-400">
                            <span>Réduction (<?= e($summary['coupon_code']) ?>)</span>
                            <span id="co-discount" data-val="<?= $summary['discount'] ?>">-<?= format_price($summary['discount']) ?></span>
                        </div>
                    <?php else: ?>
                        <span id="co-discount" data-val="0" class="hidden"></span>
                    <?php endif; ?>

                    <div class="flex justify-between text-gray-400">
                        <span>Frais de livraison</span>
                        <span class="text-white font-medium" id="co-shipping-fee"><?= format_price($zones[0]['fee'] ?? 0) ?></span>
                    </div>

                    <div class="pt-4 border-t border-white/10 flex justify-between items-baseline">
                        <span class="font-extrabold text-white text-lg">Total à payer</span>
                        <span class="text-2xl font-black text-gold-400" id="co-total">
                            <?= format_price($summary['total'] + ($zones[0]['fee'] ?? 0)) ?>
                        </span>
                    </div>
                </div>

                <button type="submit" id="btn-submit-order" class="w-full py-4 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-extrabold text-center text-sm shadow-xl shadow-gold-500/20 transition-all hover:scale-102">
                    Confirmer et Commander
                </button>

                <p class="text-[11px] text-gray-500 text-center">
                    En validant votre commande, vous acceptez nos <a href="<?= route('terms') ?>" class="text-gold-400 hover:underline">Conditions Générales de Vente</a>.
                </p>
            </div>
        </div>

    </form>
</div>

<?php \App\Core\View::stop(); ?>
