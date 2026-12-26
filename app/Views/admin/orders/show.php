<?php \App\Core\View::start('content'); ?>

<div class="max-w-4xl mx-auto space-y-8">
    <div class="flex items-center justify-between border-b border-white/10 pb-4">
        <div>
            <a href="<?= route('admin.orders') ?>" class="text-xs text-gold-400 hover:underline">&larr; Retour aux commandes</a>
            <h2 class="text-2xl font-extrabold text-white mt-1">Commande <?= e($order['order_number']) ?></h2>
            <span class="text-xs text-gray-500">Passée le <?= date('d/m/Y à H:i', strtotime($order['created_at'])) ?></span>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="<?= e(\App\Models\Order::whatsappReceiptUrl($order)) ?>" target="_blank" rel="noopener noreferrer"
               class="px-4 py-2 rounded-xl text-xs font-bold bg-[#25D366] hover:bg-[#20ba59] text-white flex items-center gap-1.5 shadow-lg shadow-[#25D366]/20 transition-all">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                Envoyer le Reçu WhatsApp
            </a>
            <button onclick="window.print()" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-300 hover:text-white glass-panel flex items-center gap-1.5 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Imprimer le Reçu
            </button>
            <div class="text-right">
                <span class="text-xs text-gray-400 block">Total Commande</span>
                <span class="text-2xl font-black text-gold-400"><?= format_price($order['total']) ?></span>
            </div>
        </div>
    </div>

    <!-- Status Editor Card -->
    <div class="glass-panel p-6 rounded-3xl space-y-4">
        <h3 class="font-bold text-white text-sm">Gestion des Statuts & Règlement</h3>
        <form id="admin-order-status-form" data-order-id="<?= $order['id'] ?>" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <?= csrf_field() ?>
            <div>
                <label class="block text-xs text-gray-400 mb-1">Statut Commande</label>
                <select name="status" class="w-full bg-[#12141c] text-white text-xs px-3 py-2.5 rounded-xl border border-white/10 focus:border-gold-400">
                    <?php foreach (['pending' => 'En attente', 'confirmed' => 'Confirmée', 'processing' => 'Préparation', 'shipped' => 'Expédiée', 'delivered' => 'Livrée / Remise', 'cancelled' => 'Annulée'] as $k => $lbl): ?>
                        <option value="<?= $k ?>" <?= $order['status'] === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs text-gray-400 mb-1">Statut Paiement</label>
                <select name="payment_status" class="w-full bg-[#12141c] text-white text-xs px-3 py-2.5 rounded-xl border border-white/10 focus:border-gold-400">
                    <?php foreach (['pending' => 'En attente', 'paid' => 'Payé', 'failed' => 'Échoué', 'refunded' => 'Remboursé'] as $k => $lbl): ?>
                        <option value="<?= $k ?>" <?= $order['payment_status'] === $k ? 'selected' : '' ?>><?= $lbl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="bg-gold-500 hover:bg-gold-400 text-black font-bold text-xs py-2.5 px-4 rounded-xl transition-all cursor-pointer">
                Mettre à jour
            </button>
        </form>
    </div>

    <!-- Customer & Delivery & Payment Info -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="glass-panel p-6 rounded-3xl space-y-2 text-xs">
            <h4 class="font-bold text-white text-sm border-b border-white/10 pb-2">Informations Client</h4>
            <p><strong class="text-gray-400">Nom :</strong> <span class="text-white"><?= e($order['customer_firstname']) ?> <?= e($order['customer_lastname']) ?></span></p>
            <p><strong class="text-gray-400">Email :</strong> <span class="text-white"><?= e($order['customer_email']) ?></span></p>
            <p><strong class="text-gray-400">Téléphone :</strong> <span class="text-white"><?= e($order['customer_phone']) ?></span></p>
            <?php if (!empty($order['shipping_notes'])): ?>
                <p><strong class="text-gray-400">Notes :</strong> <span class="text-amber-400"><?= e($order['shipping_notes']) ?></span></p>
            <?php endif; ?>
        </div>

        <div class="glass-panel p-6 rounded-3xl space-y-2 text-xs">
            <h4 class="font-bold text-white text-sm border-b border-white/10 pb-2">Paiement & Canal</h4>
            <?php
                $methodLabel = match($order['payment_method']) {
                    'wave' => 'Wave Mobile Money',
                    'orange_money' => 'Orange Money',
                    'cash' => 'Espèces (Cash Caisse)',
                    'cod' => 'Paiement à la livraison',
                    default => strtoupper($order['payment_method'])
                };
            ?>
            <p><strong class="text-gray-400">Mode de paiement :</strong> <span class="text-gold-400 font-bold"><?= $methodLabel ?></span></p>
            <p><strong class="text-gray-400">Canal :</strong> <span class="text-white"><?= str_starts_with($order['order_number'], 'EB-VNT-') ? 'Vente directe en boutique (Caisse)' : 'Commande en ligne sur le site' ?></span></p>
            <p><strong class="text-gray-400">Lieu / Ville :</strong> <span class="text-white"><?= e($order['shipping_city'] ?? 'Dakar') ?></span></p>
            <p><strong class="text-gray-400">Frais de port :</strong> <span class="text-white"><?= format_price($order['shipping_cost']) ?></span></p>
        </div>
    </div>

    <!-- Items List -->
    <div class="glass-panel p-6 rounded-3xl space-y-4">
        <h4 class="font-bold text-white text-sm border-b border-white/10 pb-2">Articles commandés</h4>
        <div class="divide-y divide-white/5">
            <?php foreach ($order['items'] as $item): ?>
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-white"><?= e($item['product_name']) ?></div>
                        <div class="text-gray-500 font-mono">Quantité: <?= $item['quantity'] ?> × <?= format_price($item['unit_price']) ?></div>
                    </div>
                    <div class="font-bold text-gold-400">
                        <?= format_price($item['total_price']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
