<?php \App\Core\View::start('content'); ?>

<div class="space-y-6">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-gold-400/20 text-gold-400 border border-gold-400/30 font-bold uppercase tracking-wider">Caisse Boutique</span>
                <span class="text-xs text-gray-400">• Ventes Directes par le Gérant</span>
            </div>
            <h1 class="text-2xl font-black text-white">
                Historique des Ventes en Caisse
            </h1>
            <p class="text-xs text-gray-400 mt-0.5">Retrouvez toutes les ventes directes comptabilisées au comptoir, avec les modes de paiement associés.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="<?= route('admin.sales.create') ?>" class="px-5 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-black font-extrabold text-xs shadow-lg shadow-gold-500/20 transition-all flex items-center gap-2">
                <span>+</span>
                <span>Enregistrer une Vente</span>
            </a>
            <a href="<?= route('admin.orders') ?>" class="px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white border border-white/10 text-xs font-semibold transition-all">
                <span>Commandes Clients &rarr;</span>
            </a>
        </div>
    </div>

    <!-- Indicateurs rapides Caisse -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-panel p-5 rounded-2xl border border-white/10 bg-[#111420]">
            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Chiffre d'Affaires Caisse Total</span>
            <div class="text-2xl font-black text-gold-400 font-mono mt-1"><?= format_price($totalSalesRevenue) ?></div>
            <span class="text-[10px] text-gray-500 mt-1 block">Toutes les ventes directes cumulées</span>
        </div>

        <div class="glass-panel p-5 rounded-2xl border border-white/10 bg-[#111420]">
            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Encaissé Aujourd'hui (Caisse)</span>
            <div class="text-2xl font-black text-emerald-400 font-mono mt-1"><?= format_price($todaySalesRevenue) ?></div>
            <span class="text-[10px] text-gray-500 mt-1 block">Règlements reçus ce jour</span>
        </div>

        <div class="glass-panel p-5 rounded-2xl border border-white/10 bg-[#111420]">
            <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider block">Ventes Effectuées Aujourd'hui</span>
            <div class="text-2xl font-black text-white font-mono mt-1"><?= $todaySalesCount ?></div>
            <span class="text-[10px] text-gray-500 mt-1 block">Nombre d'encaissements en boutique</span>
        </div>
    </div>

    <!-- Tableau de l'historique des ventes -->
    <div class="glass-panel rounded-2xl overflow-hidden p-5 border border-white/10 bg-[#111420]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-white/10 uppercase text-[10px] tracking-wider">
                        <th class="pb-3">Date & Heure</th>
                        <th class="pb-3">Réf. Vente</th>
                        <th class="pb-3">Client</th>
                        <th class="pb-3">Montant</th>
                        <th class="pb-3">Mode de Règlement</th>
                        <th class="pb-3">Statut</th>
                        <th class="pb-3 text-right">Détails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-500">
                                Aucune vente directe enregistrée pour le moment.<br>
                                <a href="<?= route('admin.sales.create') ?>" class="text-gold-400 hover:underline mt-2 inline-block font-semibold">Enregistrer votre première vente &rarr;</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $s): ?>
                            <?php
                                $methodBadge = match($s['payment_method']) {
                                    'wave' => ['label' => 'Wave', 'class' => 'bg-blue-500/15 text-blue-400 border border-blue-500/30', 'logo' => 'payments/wave.png'],
                                    'orange_money' => ['label' => 'Orange Money', 'class' => 'bg-orange-500/15 text-orange-400 border border-orange-500/30', 'logo' => 'payments/orange-money.svg'],
                                    'cash' => ['label' => 'Espèces (Cash)', 'class' => 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30', 'logo' => 'payments/cash.svg'],
                                    default => ['label' => strtoupper($s['payment_method']), 'class' => 'bg-gray-500/15 text-gray-300', 'logo' => null]
                                };
                            ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-3.5 text-gray-400 whitespace-nowrap">
                                    <span class="text-white font-medium"><?= date('d/m/Y', strtotime($s['created_at'])) ?></span>
                                    <span class="text-[10px] text-gray-500 block"><?= date('H:i', strtotime($s['created_at'])) ?></span>
                                </td>
                                <td class="py-3.5 font-mono font-bold text-white whitespace-nowrap">
                                    <?= e($s['order_number']) ?>
                                </td>
                                <td class="py-3.5 text-gray-300">
                                    <div class="font-medium text-white"><?= e($s['customer_firstname']) ?> <?= e($s['customer_lastname']) ?></div>
                                    <?php if (!empty($s['customer_phone']) && $s['customer_phone'] !== '+221 77 000 00 00'): ?>
                                        <div class="text-[10px] text-gray-500"><?= e($s['customer_phone']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 font-black text-gold-400 font-mono text-sm whitespace-nowrap">
                                    <?= format_price($s['total']) ?>
                                </td>
                                <td class="py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold <?= $methodBadge['class'] ?>">
                                        <?= $methodBadge['label'] ?>
                                    </span>
                                </td>
                                <td class="py-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">
                                        Encaissé & Livré
                                    </span>
                                </td>
                                <td class="py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="<?= e(\App\Models\Order::whatsappReceiptUrl($s)) ?>" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#25D366]/15 hover:bg-[#25D366] text-[#25D366] hover:text-white border border-[#25D366]/30 text-[11px] font-bold transition-all"
                                       title="Envoyer le reçu sur WhatsApp">
                                        WhatsApp
                                    </a>
                                    <a href="<?= route('admin.orders.show', ['id' => $s['id']]) ?>" class="text-gray-300 hover:text-gold-400 font-semibold px-2 py-1 rounded hover:bg-white/5 transition-colors">
                                        Voir reçu
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php \App\Core\View::stop(); ?>
