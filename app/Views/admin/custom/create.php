<?php \App\Core\View::start('content'); ?>

<div class="max-w-5xl mx-auto space-y-6">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-sky-400 font-semibold mb-1">
                <a href="<?= route('admin.dashboard') ?>" class="hover:underline">Dashboard</a> &gt;
                <a href="<?= route('admin.custom') ?>" class="hover:underline">Custom &amp; Designs</a> &gt;
                <span class="text-slate-400">Enregistrer une Customisation</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                Enregistrer une Customisation
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Enregistrez une prestation de customisation réalisée en boutique, encaissez (Wave, Orange Money, Espèces) et envoyez le reçu directement sur WhatsApp.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="<?= route('admin.custom') ?>"
               class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-white/[0.05] hover:bg-white/10 border border-white/10 transition-all">
                &larr; Retour aux designs
            </a>
        </div>
    </div>

    <?php if (!empty($lastReceipt)): ?>
        <!-- BANNIÈRE REÇU CUSTOMISATION VALIDÉE + ENVOI DIRECT WHATSAPP -->
        <div id="custom-wa-receipt-card" class="p-5 rounded-2xl bg-gradient-to-r from-emerald-950/80 via-[#0d1c2e] to-[#0a1424] border-2 border-[#25D366]/50 shadow-2xl shadow-[#25D366]/10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#25D366]/20 text-[#25D366] border border-[#25D366]/40">
                        Customisation encaissée • Reçu prêt
                    </span>
                    <span class="text-xs font-mono font-bold text-white"><?= e($lastReceipt['order_number']) ?></span>
                </div>
                <p class="text-sm font-bold text-white">
                    Client : <span class="text-sky-300"><?= e($lastReceipt['customer_name']) ?></span>
                    (<span class="font-mono text-emerald-300"><?= e($lastReceipt['customer_phone']) ?></span>)
                    — <span class="font-mono text-sky-400"><?= e($lastReceipt['total_formatted']) ?></span>
                </p>
                <p class="text-[11px] text-slate-300">
                    Design : <strong class="text-white"><?= e($lastReceipt['design_title']) ?></strong> • Règlement : <?= e($lastReceipt['payment_label']) ?>.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0 w-full md:w-auto">
                <a href="<?= e($lastReceipt['whatsapp_url']) ?>"
                   target="_blank" rel="noopener noreferrer"
                   class="flex-1 md:flex-none px-5 py-3 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs shadow-lg shadow-[#25D366]/30 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Envoyer le reçu WhatsApp</span>
                </a>
                <a href="<?= route('admin.orders.show', ['id' => $lastReceipt['order_id']]) ?>"
                   target="_blank"
                   class="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs transition-all">
                    Imprimer le reçu
                </a>
            </div>
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const waUrl = <?= json_encode($lastReceipt['whatsapp_url'], JSON_UNESCAPED_SLASHES) ?>;
                if (waUrl) {
                    window.open(waUrl, '_blank', 'noopener,noreferrer');
                }
            });
        </script>
    <?php endif; ?>

    <!-- Formulaire d'enregistrement -->
    <form action="<?= route('admin.custom.store') ?>" method="POST" id="record-custom-form" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <?= csrf_field() ?>

        <!-- Colonne gauche (2 cols) : Client & Détails de la customisation -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Carte 1 : Client -->
            <div class="dash-card p-5 sm:p-6 space-y-4">
                <h2 class="text-sm font-bold text-white border-b border-white/[0.08] pb-3">
                    1. Informations Client
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="customer_name" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Nom du client <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" id="customer_name" name="customer_name" required
                               value="<?= e((string) old('customer_name')) ?>"
                               placeholder="Ex : Moussa Diop"
                               class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border <?= error('customer_name') ? 'border-rose-500' : 'border-white/10' ?> focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/25">
                        <?php if ($err = error('customer_name')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Téléphone WhatsApp <span class="text-rose-400">*</span>
                        </label>
                        <input type="tel" id="phone" name="phone" required
                               value="<?= e((string) old('phone')) ?>"
                               placeholder="Ex : 77 473 14 93"
                               class="w-full bg-[#0e1320] text-white font-mono text-sm px-4 py-3 rounded-xl border <?= error('phone') ? 'border-rose-500' : 'border-white/10' ?> focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/25">
                        <span id="custom-phone-hint" class="text-[10px] text-slate-400 mt-1 block">Utilisé pour envoyer le reçu directement sur WhatsApp.</span>
                        <?php if ($err = error('phone')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Carte 2 : Appareil & Design -->
            <div class="dash-card p-5 sm:p-6 space-y-4">
                <h2 class="text-sm font-bold text-white border-b border-white/[0.08] pb-3">
                    2. Appareil &amp; Design de Customisation
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="design_id" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Modèle / Skin du catalogue
                        </label>
                        <select id="design_id" name="design_id"
                                class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none cursor-pointer">
                            <option value="" data-price="">-- Design personnalisé / Sur-mesure --</option>
                            <?php $oldDesign = (string) old('design_id'); foreach ($designs as $d): ?>
                                <option value="<?= $d['id'] ?>" data-price="<?= (int) $d['price'] ?>" <?= $oldDesign === (string) $d['id'] ? 'selected' : '' ?>>
                                    <?= e($d['title']) ?> (<?= format_price($d['price']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="custom_design_title" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Ou nom du design sur-mesure
                        </label>
                        <input type="text" id="custom_design_title" name="custom_design_title"
                               value="<?= e((string) old('custom_design_title')) ?>"
                               placeholder="Ex : Logo entreprise, Anime Naruto, Carbone..."
                               class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="computer_type" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Type d'appareil <span class="text-rose-400">*</span>
                        </label>
                        <?php $oldType = (string) old('computer_type', 'PC Portable'); ?>
                        <select id="computer_type" name="computer_type" required
                                class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none cursor-pointer">
                            <?php foreach (['PC Portable', 'MacBook', 'PC Gaming', 'Tour PC', 'Téléphone / Tablette', 'Console / Manette', 'Autre'] as $opt): ?>
                                <option value="<?= e($opt) ?>" <?= $oldType === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="device_model" class="block text-xs font-semibold text-slate-300 mb-1.5">
                            Modèle / Taille (optionnel)
                        </label>
                        <input type="text" id="device_model" name="device_model"
                               value="<?= e((string) old('device_model')) ?>"
                               placeholder="Ex : HP EliteBook 14'', MacBook Air M2..."
                               class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="usage_type" class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Zone customisée / Formule <span class="text-rose-400">*</span>
                    </label>
                    <?php $oldZone = (string) old('usage_type', 'Dessus uniquement'); ?>
                    <select id="usage_type" name="usage_type" required
                            class="w-full bg-[#0e1320] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none cursor-pointer">
                        <option value="Dessus uniquement" data-suggested="5000" <?= $oldZone === 'Dessus uniquement' ? 'selected' : '' ?>>Dessus uniquement (5 000 FCFA)</option>
                        <option value="Complet (dessus + intérieur)" data-suggested="10000" <?= $oldZone === 'Complet (dessus + intérieur)' ? 'selected' : '' ?>>Complet dessus + intérieur (10 000 FCFA)</option>
                        <option value="Création graphique sur-mesure" data-suggested="7500" <?= $oldZone === 'Création graphique sur-mesure' ? 'selected' : '' ?>>Création graphique sur-mesure</option>
                        <option value="Skin téléphone / accessoire" data-suggested="3000" <?= $oldZone === 'Skin téléphone / accessoire' ? 'selected' : '' ?>>Skin téléphone / accessoire (3 000 FCFA)</option>
                    </select>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Notes atelier (optionnel)
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                              placeholder="Finition mat/brillant, délai de retrait, remarque particulière..."
                              class="w-full bg-[#0e1320] text-white text-xs p-3.5 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none"><?= e((string) old('notes')) ?></textarea>
                </div>
            </div>

        </div>

        <!-- Colonne droite (1 col) : Tarif, Paiement & Validation -->
        <div class="space-y-6">

            <div class="dash-card p-5 sm:p-6 space-y-5">
                <h2 class="text-sm font-bold text-white border-b border-white/[0.08] pb-3">
                    3. Tarif &amp; Règlement
                </h2>

                <div>
                    <label for="amount" class="block text-xs font-semibold text-slate-300 mb-1.5">
                        Montant (FCFA) <span class="text-rose-400">*</span>
                    </label>
                    <input type="number" id="amount" name="amount" min="0" step="1" required
                           value="<?= e((string) old('amount', '5000')) ?>"
                           class="w-full bg-[#0e1320] text-sky-300 font-mono font-black text-lg px-4 py-3 rounded-xl border <?= error('amount') ? 'border-rose-500' : 'border-sky-400/30' ?> focus:border-sky-400 focus:outline-none">
                    <?php if ($err = error('amount')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                </div>

                <!-- Mode de paiement -->
                <?php $oldMethod = (string) old('payment_method', 'wave'); ?>
                <div class="space-y-2">
                    <span class="block text-xs font-semibold text-slate-300">Mode de règlement <span class="text-rose-400">*</span></span>

                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#0e1320] border border-white/10 hover:border-sky-400/50 cursor-pointer transition-all">
                        <input type="radio" name="payment_method" value="wave" <?= $oldMethod === 'wave' ? 'checked' : '' ?> class="text-sky-500 focus:ring-sky-400">
                        <span class="bg-[#1EA1F2] rounded-lg px-2 py-1 inline-flex items-center justify-center h-7">
                            <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave" class="h-4 w-auto object-contain">
                        </span>
                        <span class="text-xs font-bold text-white">Wave</span>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#0e1320] border border-white/10 hover:border-orange-400/50 cursor-pointer transition-all">
                        <input type="radio" name="payment_method" value="orange_money" <?= $oldMethod === 'orange_money' ? 'checked' : '' ?> class="text-orange-500 focus:ring-orange-400">
                        <span class="bg-white rounded-lg px-2 py-1 inline-flex items-center justify-center h-7">
                            <img src="<?= asset('images/payments/orange-money.svg') ?>" alt="Orange Money" class="h-4 w-auto max-w-[70px] object-contain">
                        </span>
                        <span class="text-xs font-bold text-white">Orange Money</span>
                    </label>

                    <label class="flex items-center gap-3 p-3 rounded-xl bg-[#0e1320] border border-white/10 hover:border-emerald-400/50 cursor-pointer transition-all">
                        <input type="radio" name="payment_method" value="cash" <?= $oldMethod === 'cash' ? 'checked' : '' ?> class="text-emerald-500 focus:ring-emerald-400">
                        <span class="bg-emerald-500 rounded-lg px-2 py-1 inline-flex items-center justify-center h-7">
                            <img src="<?= asset('images/payments/cash.svg') ?>" alt="Espèces" class="h-4 w-auto object-contain">
                        </span>
                        <span class="text-xs font-bold text-white">Espèces (Boutique)</span>
                    </label>
                </div>

                <!-- Statut encaissement -->
                <?php $oldPayStatus = (string) old('payment_status', 'paid'); ?>
                <div class="space-y-2 pt-2 border-t border-white/[0.08]">
                    <span class="block text-xs font-semibold text-slate-300">Action à l'enregistrement</span>

                    <label class="flex items-start gap-2.5 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/25 cursor-pointer">
                        <input type="radio" name="payment_status" value="paid" <?= $oldPayStatus === 'paid' ? 'checked' : '' ?> class="mt-0.5 text-emerald-500 focus:ring-emerald-400">
                        <span class="text-xs">
                            <strong class="text-white block">Payée &amp; Encaissée maintenant</strong>
                            <span class="text-[10px] text-slate-400">Ajoutée au chiffre d'affaires du dashboard + reçu WhatsApp immédiat.</span>
                        </span>
                    </label>

                    <label class="flex items-start gap-2.5 p-3 rounded-xl bg-white/[0.03] border border-white/10 cursor-pointer">
                        <input type="radio" name="payment_status" value="pending" <?= $oldPayStatus === 'pending' ? 'checked' : '' ?> class="mt-0.5 text-amber-500 focus:ring-amber-400">
                        <span class="text-xs">
                            <strong class="text-white block">En attente de pose / Devis</strong>
                            <span class="text-[10px] text-slate-400">Enregistre uniquement le suivi atelier (paiement au retrait).</span>
                        </span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-5 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-black text-sm shadow-xl shadow-sky-500/25 transition-all cursor-pointer">
                    Enregistrer la Customisation
                </button>
            </div>

        </div>
    </form>

    <!-- Historique des dernières customisations enregistrées -->
    <?php if (!empty($recentRecords)): ?>
        <div class="dash-card p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-white/[0.08] pb-3">
                <h2 class="text-sm font-bold text-white">Dernières Customisations Enregistrées</h2>
                <a href="<?= route('admin.custom') ?>#requests" class="text-xs text-sky-400 hover:underline font-semibold">Tout voir &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase text-[10px] tracking-wider border-b border-white/10">
                            <th class="pb-3 pr-3">Date</th>
                            <th class="pb-3 pr-3">Client</th>
                            <th class="pb-3 pr-3">Appareil &amp; Formule</th>
                            <th class="pb-3 pr-3">Design</th>
                            <th class="pb-3 pr-3">Tarif</th>
                            <th class="pb-3 text-right">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/[0.05]">
                        <?php foreach ($recentRecords as $rec): ?>
                            <?php
                                $stMap = [
                                    'new' => ['label' => 'Nouveau', 'cls' => 'bg-sky-500/15 text-sky-300 border-sky-400/30'],
                                    'contacted' => ['label' => 'Contacté', 'cls' => 'bg-indigo-500/15 text-indigo-300 border-indigo-400/30'],
                                    'quoted' => ['label' => 'En attente', 'cls' => 'bg-amber-500/15 text-amber-300 border-amber-400/30'],
                                    'closed' => ['label' => 'Terminé / Payé', 'cls' => 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30'],
                                ];
                                $st = $stMap[$rec['status'] ?? 'new'] ?? $stMap['new'];
                            ?>
                            <tr class="hover:bg-white/[0.03]">
                                <td class="py-3 pr-3 text-slate-400 whitespace-nowrap"><?= !empty($rec['created_at']) ? date('d/m H:i', strtotime($rec['created_at'])) : '—' ?></td>
                                <td class="py-3 pr-3">
                                    <span class="font-bold text-white block"><?= e($rec['name']) ?></span>
                                    <span class="text-[11px] font-mono text-slate-400"><?= e($rec['phone']) ?></span>
                                </td>
                                <td class="py-3 pr-3 text-slate-300">
                                    <span class="font-semibold text-white block"><?= e($rec['computer_type']) ?><?= !empty($rec['cpu']) ? ' — ' . e($rec['cpu']) : '' ?></span>
                                    <span class="text-[11px] text-slate-400"><?= e($rec['usage_type']) ?></span>
                                </td>
                                <td class="py-3 pr-3 text-sky-300 font-semibold"><?= e($rec['storage'] ?? 'Sur-mesure') ?></td>
                                <td class="py-3 pr-3 font-mono font-bold text-white whitespace-nowrap"><?= e($rec['budget']) ?></td>
                                <td class="py-3 text-right whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border <?= $st['cls'] ?>"><?= $st['label'] ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const designSelect = document.getElementById('design_id');
    const zoneSelect = document.getElementById('usage_type');
    const amountInput = document.getElementById('amount');
    const phoneInput = document.getElementById('phone');
    const phoneHint = document.getElementById('custom-phone-hint');

    designSelect?.addEventListener('change', () => {
        const opt = designSelect.options[designSelect.selectedIndex];
        const price = opt?.dataset?.price;
        if (price && amountInput) {
            amountInput.value = price;
        }
    });

    zoneSelect?.addEventListener('change', () => {
        const opt = zoneSelect.options[zoneSelect.selectedIndex];
        const suggested = opt?.dataset?.suggested;
        if (suggested && amountInput && (!designSelect || !designSelect.value)) {
            amountInput.value = suggested;
        }
    });

    phoneInput?.addEventListener('input', () => {
        const digits = (phoneInput.value || '').replace(/\D/g, '');
        if (!phoneHint || phoneInput.value.trim() === '') return;
        if (digits.length >= 9) {
            phoneHint.textContent = 'Numéro WhatsApp valide — prêt pour l\'envoi du reçu.';
            phoneHint.className = 'text-[10px] text-emerald-400 mt-1 block font-semibold';
        } else {
            phoneHint.textContent = 'Saisissez au moins 9 chiffres (ex : 77 473 14 93).';
            phoneHint.className = 'text-[10px] text-rose-400 mt-1 block font-semibold';
        }
    });
});
</script>

<?php \App\Core\View::stop(); ?>
