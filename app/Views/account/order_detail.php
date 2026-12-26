<?php \App\Core\View::start('content'); ?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="<?= route('account.orders') ?>" class="text-xs text-sky-400 hover:underline">&larr; Retour à mes commandes</a>
            <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">
                Commande <span class="font-mono text-sky-400"><?= e($order['order_number']) ?></span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Passée le <?= date('d/m/Y à H:i', strtotime((string) $order['created_at'])) ?>
            </p>
        </div>

        <a href="<?= whatsapp_url('Bonjour Élite Business, je souhaite un suivi sur ma commande ' . $order['order_number']) ?>"
           target="_blank" rel="noopener"
           class="px-5 py-2.5 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs shadow-lg self-start sm:self-auto">
            Suivi WhatsApp
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="glass-panel p-6 rounded-2xl border border-white/10 space-y-2 text-xs">
            <h2 class="text-sky-400 font-extrabold uppercase tracking-wider text-[11px]">Livraison</h2>
            <p class="text-white font-bold text-sm"><?= e($order['customer_firstname'] . ' ' . $order['customer_lastname']) ?></p>
            <p class="text-slate-300"><?= e($order['shipping_address']) ?>, <?= e($order['shipping_city']) ?></p>
            <p class="text-slate-400">Téléphone : <?= e($order['customer_phone']) ?></p>
        </div>

        <div class="glass-panel p-6 rounded-2xl border border-white/10 space-y-2 text-xs">
            <h2 class="text-sky-400 font-extrabold uppercase tracking-wider text-[11px]">Paiement &amp; Statut</h2>
            <p class="text-slate-300">Mode : <strong class="text-white uppercase"><?= e((string) $order['payment_method']) ?></strong></p>
            <p class="text-slate-300">Statut paiement : <strong class="text-white uppercase"><?= e((string) $order['payment_status']) ?></strong></p>
            <p class="text-slate-300">Statut commande : <strong class="text-sky-300 uppercase"><?= e((string) $order['status']) ?></strong></p>
            <?php if ($order['payment_status'] !== 'paid' && $order['payment_method'] === 'wave'): ?>
                <div class="pt-2">
                    <a href="<?= wave_payment_url() ?>" target="_blank" rel="noopener"
                       class="inline-block px-4 py-2 rounded-full bg-[#1dc4ff] hover:bg-[#0ea5e9] text-slate-950 font-extrabold text-[11px]">
                        Régler maintenant avec Wave &rarr;
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-sky-400/15 space-y-4">
        <h2 class="text-sm font-extrabold text-white uppercase tracking-wider">Articles commandés</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-slate-400 border-b border-white/10">
                        <th class="pb-3">Article</th>
                        <th class="pb-3 text-center">Qté</th>
                        <th class="pb-3 text-right">Prix unitaire</th>
                        <th class="pb-3 text-right">Sous-total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php foreach ($order['items'] ?? [] as $item): ?>
                        <tr>
                            <td class="py-3.5 text-white font-semibold">
                                <?= e($item['product_name']) ?>
                                <?php if (!empty($item['variant_name'])): ?>
                                    <span class="block text-[11px] text-slate-400"><?= e($item['variant_name']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 text-center text-slate-300"><?= (int) $item['quantity'] ?></td>
                            <td class="py-3.5 text-right text-slate-300"><?= format_price($item['unit_price']) ?></td>
                            <td class="py-3.5 text-right font-bold text-white"><?= format_price($item['total_price']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="border-t border-white/10 pt-4 space-y-1.5 text-xs max-w-xs ml-auto">
            <div class="flex justify-between text-slate-400">
                <span>Sous-total</span>
                <span><?= format_price($order['subtotal']) ?></span>
            </div>
            <?php if ((float) ($order['discount_amount'] ?? 0) > 0): ?>
                <div class="flex justify-between text-emerald-400">
                    <span>Remise</span>
                    <span>-<?= format_price($order['discount_amount']) ?></span>
                </div>
            <?php endif; ?>
            <div class="flex justify-between text-slate-400">
                <span>Livraison</span>
                <span><?= format_price($order['shipping_cost']) ?></span>
            </div>
            <div class="flex justify-between text-base font-black text-sky-400 pt-2 border-t border-white/10">
                <span>Total</span>
                <span><?= format_price($order['total']) ?></span>
            </div>
        </div>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
