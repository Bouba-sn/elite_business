<?php \App\Core\View::start('content'); ?>

<div class="max-w-3xl mx-auto px-4 py-16 text-center space-y-6">
    <div class="w-20 h-20 mx-auto rounded-full bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    </div>

    <h1 class="text-3xl font-extrabold text-white">Merci pour votre commande !</h1>
    <p class="text-sm text-gray-400 max-w-lg mx-auto">
        Votre commande <strong class="text-gold-400 font-mono text-base"><?= e($order['order_number']) ?></strong> a été enregistrée avec succès. Un e-mail récapitulatif a été envoyé à <strong class="text-white"><?= e($order['customer_email']) ?></strong>.
    </p>

    <!-- Wave Payment Call-To-Action Box (If Wave) -->
    <?php if (($order['payment_method'] ?? 'wave') === 'wave'): ?>
        <div class="p-6 sm:p-8 bg-gradient-to-r from-[#0a1b33] via-[#0d2242] to-[#0b1626] border-2 border-blue-500/60 rounded-3xl text-center space-y-5 max-w-xl mx-auto shadow-2xl shadow-blue-500/20 relative overflow-hidden">
            <div class="flex items-center justify-center gap-3">
                <div class="h-10 px-3.5 bg-white rounded-xl flex items-center justify-center shrink-0 shadow-md">
                    <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave Officiel" class="h-6 w-auto object-contain">
                </div>
                <span class="text-xl sm:text-2xl font-black text-white">Règlement Wave Requis</span>
            </div>

            <p class="text-sm text-blue-200 leading-relaxed">
                Votre commande est pré-enregistrée sous le n° <strong class="text-white font-mono font-bold"><?= e($order['order_number']) ?></strong>.<br>
                Pour déclencher la préparation et l'expédition immédiate sous 24h, veuillez procéder au règlement de votre commande :
            </p>

            <div class="pt-2">
                <a href="<?= wave_payment_url() ?>" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center justify-center gap-3 w-full py-4 px-6 rounded-full bg-[#1DC3EC] hover:bg-[#18A4C7] text-white font-black text-base transition-all shadow-xl shadow-[#1DC3EC]/30 hover:scale-103 active:scale-95">
                    <span>Payer <?= format_price($order['total']) ?> avec Wave</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="pt-2 text-xs text-blue-300 flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Lien officiel Wave sécurisé • 0% de frais supplémentaires</span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Details Box -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl text-left space-y-4 max-w-xl mx-auto">
        <h2 class="font-bold text-white text-base border-b border-white/10 pb-3">Détails de la commande</h2>
        
        <div class="space-y-2 text-sm">
            <div class="flex justify-between text-gray-400">
                <span>Destinataire</span>
                <span class="text-white font-medium"><?= e($order['customer_firstname']) ?> <?= e($order['customer_lastname']) ?></span>
            </div>
            <div class="flex justify-between text-gray-400">
                <span>Téléphone</span>
                <span class="text-white font-medium"><?= e($order['customer_phone']) ?></span>
            </div>
            <div class="flex justify-between text-gray-400">
                <span>Lieu de livraison</span>
                <span class="text-white font-medium"><?= e($order['shipping_city']) ?></span>
            </div>
            <div class="flex justify-between text-gray-400">
                <span>Mode de paiement</span>
                <span class="text-gold-400 font-semibold uppercase text-xs"><?= e($order['payment_method']) ?></span>
            </div>
            <div class="flex justify-between text-gray-400 pt-2 border-t border-white/5">
                <span class="font-bold text-white">Total</span>
                <span class="font-extrabold text-gold-400 text-lg"><?= format_price($order['total']) ?></span>
            </div>
        </div>
    </div>

    <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
        <a href="<?= route('home') ?>" class="px-8 py-3.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold text-sm transition-all shadow-lg shadow-gold-500/20">
            Retour à l'accueil
        </a>
        <a href="<?= whatsapp_url("Bonjour, je viens de passer la commande " . $order['order_number'] . " d'un montant de " . format_price($order['total']) . " via Wave.") ?>" target="_blank" rel="noopener" class="px-6 py-3.5 rounded-full bg-[#25D366]/20 border border-[#25D366]/40 text-[#25D366] font-semibold text-sm hover:bg-[#25D366] hover:text-white transition-all flex items-center gap-2">
            Confirmer sur WhatsApp (77 473 14 93)
        </a>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
