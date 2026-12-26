<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="<?= route('account') ?>" class="text-xs text-sky-400 hover:underline">&larr; Retour à mon espace</a>
            <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">Mes Commandes</h1>
            <p class="text-xs text-slate-400 mt-1">Suivez l'historique complet et le statut de toutes vos commandes Élite Business.</p>
        </div>
        <a href="<?= route('shop') ?>" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] text-white font-bold text-xs shadow-lg self-start sm:self-auto">
            Continuer mes achats
        </a>
    </div>

    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-sky-400/15">
        <?php if (empty($orders)): ?>
            <div class="text-center py-12 space-y-4">
                <p class="text-sm text-slate-400">Vous n'avez encore passé aucune commande.</p>
                <a href="<?= route('shop') ?>" class="inline-block px-6 py-3 rounded-full bg-[#1e82ff] text-white font-bold text-xs">
                    Découvrir la boutique
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-white/10 uppercase tracking-wider text-[10px]">
                            <th class="pb-3">Commande</th>
                            <th class="pb-3">Date</th>
                            <th class="pb-3">Paiement</th>
                            <th class="pb-3">Montant</th>
                            <th class="pb-3">Statut</th>
                            <th class="pb-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach ($orders as $order): ?>
                            <?php
                            $statusMap = [
                                'pending' => ['En attente', 'bg-amber-500/15 text-amber-300 border-amber-500/30'],
                                'confirmed' => ['Confirmée', 'bg-sky-500/15 text-sky-300 border-sky-500/30'],
                                'processing' => ['En préparation', 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30'],
                                'shipped' => ['Expédiée', 'bg-cyan-500/15 text-cyan-300 border-cyan-500/30'],
                                'delivered' => ['Livrée', 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'],
                                'cancelled' => ['Annulée', 'bg-rose-500/15 text-rose-300 border-rose-500/30'],
                            ];
                            [$stLabel, $stClass] = $statusMap[$order['status']] ?? [ucfirst((string) $order['status']), 'bg-slate-500/15 text-slate-300 border-slate-500/30'];
                            ?>
                            <tr class="hover:bg-white/[0.02]">
                                <td class="py-4 font-mono font-bold text-white"><?= e($order['order_number']) ?></td>
                                <td class="py-4 text-slate-400"><?= date('d/m/Y H:i', strtotime((string) $order['created_at'])) ?></td>
                                <td class="py-4 text-slate-300 uppercase"><?= e((string) $order['payment_method']) ?></td>
                                <td class="py-4 font-extrabold text-sky-400"><?= format_price($order['total']) ?></td>
                                <td class="py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border <?= $stClass ?>">
                                        <?= e($stLabel) ?>
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="<?= route('account.order_detail', ['orderNumber' => $order['order_number']]) ?>"
                                       class="px-3.5 py-1.5 rounded-full bg-sky-500/15 hover:bg-sky-500 text-sky-300 hover:text-white font-semibold transition-colors">
                                        Détails &rarr;
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
