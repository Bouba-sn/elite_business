<?php \App\Core\View::start('content'); ?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Gestion des Commandes Clients & Ventes</h2>
            <p class="text-xs text-gray-400">Distinguez clairement les commandes passées par les clients en ligne des ventes directes enregistrées en caisse</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="<?= route('admin.sales.create') ?>" class="bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-extrabold text-xs px-4 py-2.5 rounded-xl flex items-center gap-2 shadow-lg shadow-gold-500/20 active:scale-95 transition-all">
                <span>+</span>
                <span>Enregistrer une Vente (Caisse)</span>
            </a>
            <a href="<?= route('admin.sales') ?>" class="bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white border border-white/10 text-xs font-semibold px-3.5 py-2.5 rounded-xl transition-all">
                <span>Historique Caisse &rarr;</span>
            </a>
        </div>
    </div>

    <!-- Onglets de filtrage par Type : Toutes / Commandes Web / Ventes Caisse -->
    <div class="flex items-center gap-2 border-b border-white/10 pb-3">
        <a href="<?= route('admin.orders') ?>" 
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= empty($currentType) ? 'bg-gold-500 text-black shadow-md shadow-gold-500/20' : 'bg-white/5 text-gray-300 hover:text-white hover:bg-white/10' ?>">
            Toutes (<?= $onlineOrdersCount + $posSalesCount ?>)
        </a>
        <a href="<?= route('admin.orders', ['type' => 'orders']) ?>" 
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentType === 'orders' ? 'bg-blue-500 text-white shadow-md shadow-blue-500/20' : 'bg-white/5 text-gray-300 hover:text-white hover:bg-white/10' ?>">
            Commandes Clients Web (<?= $onlineOrdersCount ?>)
        </a>
        <a href="<?= route('admin.orders', ['type' => 'sales']) ?>" 
           class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all <?= $currentType === 'sales' ? 'bg-gold-500 text-black shadow-md shadow-gold-500/20' : 'bg-white/5 text-gray-300 hover:text-white hover:bg-white/10' ?>">
            Ventes Directes Caisse (<?= $posSalesCount ?>)
        </a>
    </div>

    <div class="glass-panel rounded-3xl overflow-hidden p-6 border border-white/10 bg-[#111420]">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-white/10 uppercase text-[10px] tracking-wider">
                        <th class="pb-3">Type</th>
                        <th class="pb-3">N° Référence</th>
                        <th class="pb-3">Client</th>
                        <th class="pb-3">Téléphone</th>
                        <th class="pb-3">Total</th>
                        <th class="pb-3">Paiement</th>
                        <th class="pb-3">Statut</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($orders)): ?>
                        <tr><td colspan="8" class="py-8 text-center text-gray-500">Aucun enregistrement trouvé pour ce filtre.</td></tr>
                    <?php else: ?>
                        <?php foreach ($orders as $o): ?>
                            <?php
                                $isSale = str_starts_with($o['order_number'], 'EB-VNT-');
                                $methodBadge = match($o['payment_method']) {
                                    'wave' => ['label' => 'Wave', 'class' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30'],
                                    'orange_money' => ['label' => 'Orange Money', 'class' => 'bg-orange-500/20 text-orange-400 border border-orange-500/30'],
                                    'cash' => ['label' => 'Espèces', 'class' => 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30'],
                                    'cod' => ['label' => 'Livraison (COD)', 'class' => 'bg-gray-500/20 text-gray-400 border border-gray-500/30'],
                                    default => ['label' => strtoupper($o['payment_method']), 'class' => 'bg-gray-500/20 text-gray-300']
                                };
                            ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-3">
                                    <?php if ($isSale): ?>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gold-500/15 text-gold-400 border border-gold-400/30">
                                            Vente Caisse
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-500/15 text-blue-400 border border-blue-500/30">
                                            Commande Client
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 font-mono font-bold text-white"><?= e($o['order_number']) ?></td>
                                <td class="py-3 text-gray-200"><?= e($o['customer_firstname']) ?> <?= e($o['customer_lastname']) ?></td>
                                <td class="py-3 text-gray-400"><?= e($o['customer_phone']) ?></td>
                                <td class="py-3 font-extrabold text-gold-400 font-mono"><?= format_price($o['total']) ?></td>
                                <td class="py-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $methodBadge['class'] ?>">
                                            <?= $methodBadge['label'] ?>
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-semibold <?= $o['payment_status'] === 'paid' ? 'text-emerald-400' : 'text-amber-400' ?>">
                                            (<?= $o['payment_status'] === 'paid' ? 'Payé' : 'En attente' ?>)
                                        </span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= in_array($o['status'], ['shipped', 'delivered', 'confirmed']) ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' ?>">
                                        <?= e($o['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="<?= route('admin.orders.show', ['id' => $o['id']]) ?>" class="text-gold-400 hover:underline">Gérer &rarr;</a>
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
