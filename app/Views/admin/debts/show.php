<?php \App\Core\View::start('content'); ?>

<?php
$percentPaid = $debt['total_amount'] > 0 
    ? min(100, round(($debt['paid_amount'] / $debt['total_amount']) * 100)) 
    : 100;
?>

<div class="max-w-5xl mx-auto space-y-8">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <a href="<?= route('admin.debts') ?>" class="text-xs text-gold-400 hover:underline flex items-center gap-1 mb-2">
                &larr; Retour à la liste des créances
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-white">Créance <?= e($debt['debt_number']) ?></h1>
                <?php if ($debt['status'] === 'paid'): ?>
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                        Soldé
                    </span>
                <?php elseif ($debt['status'] === 'partial'): ?>
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                        Partiellement payé
                    </span>
                <?php else: ?>
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase bg-rose-500/20 text-rose-400 border border-rose-500/30">
                        Non payé
                    </span>
                <?php endif; ?>
            </div>
            <p class="text-xs text-gray-400 mt-1">Dossier client ouvert le <?= date('d/m/Y à H:i', strtotime($debt['created_at'])) ?></p>
        </div>

        <!-- Actions rapides : Relance WhatsApp & Suppression -->
        <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <?php if ($debt['remaining_amount'] > 0): ?>
                <a href="<?= $whatsappLink ?>" target="_blank" rel="noopener" 
                   class="px-5 py-3 rounded-2xl bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs shadow-xl shadow-[#25D366]/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    <span>Relancer sur WhatsApp</span>
                </a>
            <?php endif; ?>

            <form action="<?= route('admin.debts.destroy', ['id' => $debt['id']]) ?>" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette créance ?');">
                <?= csrf_field() ?>
                <button type="submit" class="p-3 rounded-2xl bg-white/5 hover:bg-rose-500/20 text-gray-400 hover:text-rose-400 border border-white/10 transition-colors" title="Supprimer la créance">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- STATUT FINANCIER & BARRE DE PROGRESSION -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-white/10 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold">Montant Total de la Dette</span>
                <div class="text-2xl font-black font-mono text-white mt-1"><?= format_price($debt['total_amount']) ?></div>
            </div>
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold">Montant Déjà Encaissé</span>
                <div class="text-2xl font-black font-mono text-emerald-400 mt-1"><?= format_price($debt['paid_amount']) ?></div>
            </div>
            <div>
                <span class="text-xs text-gray-400 uppercase font-semibold">Reste Actuel à Payer</span>
                <div class="text-2xl font-black font-mono <?= $debt['remaining_amount'] > 0 ? 'text-rose-400' : 'text-gray-500' ?> mt-1">
                    <?= format_price($debt['remaining_amount']) ?>
                </div>
            </div>
        </div>

        <!-- Jauge visuelle -->
        <div>
            <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
                <span>Progression du recouvrement</span>
                <span class="font-bold text-white"><?= $percentPaid ?>% remboursé</span>
            </div>
            <div class="w-full bg-[#12141c] h-3.5 rounded-full overflow-hidden border border-white/10 p-0.5">
                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-emerald-400 transition-all duration-500" style="width: <?= $percentPaid ?>%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Colonne Gauche : Détails Débiteur & Objet -->
        <div class="lg:col-span-6 space-y-6">
            
            <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-white/10 space-y-4">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-white/10 pb-3">
                    Fiche Débiteur & Coordonnées
                </h2>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-gray-400">Nom du client</span>
                        <span class="text-white font-bold"><?= e($debt['customer_name']) ?></span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-gray-400">Téléphone / WhatsApp</span>
                        <a href="tel:<?= e($debt['customer_phone']) ?>" class="text-gold-400 font-mono font-bold hover:underline">
                            <?= e($debt['customer_phone']) ?>
                        </a>
                    </div>
                    <?php if (!empty($debt['customer_address'])): ?>
                        <div class="flex justify-between py-1 border-b border-white/5">
                            <span class="text-gray-400">Adresse</span>
                            <span class="text-white"><?= e($debt['customer_address']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between py-1 border-b border-white/5">
                        <span class="text-gray-400">Échéance convenue</span>
                        <span class="text-white font-bold <?= $debt['is_overdue'] ? 'text-rose-400' : '' ?>">
                            <?= !empty($debt['due_date']) ? date('d/m/Y', strtotime($debt['due_date'])) : 'Non spécifiée' ?>
                            <?php if ($debt['is_overdue']): ?>
                                <span class="text-[9px] px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-300 ml-1 font-extrabold">En retard</span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>

                <div class="pt-2">
                    <span class="text-xs text-gray-400 block font-semibold mb-1">Matériel ou Prestation :</span>
                    <div class="p-3.5 bg-[#12141c] rounded-xl border border-white/10 text-xs text-gray-200 leading-relaxed whitespace-pre-wrap">
                        <?= e($debt['description']) ?>
                    </div>
                </div>

                <?php if (!empty($debt['notes'])): ?>
                    <div class="pt-1">
                        <span class="text-xs text-gray-400 block font-semibold mb-1">Notes & Garanties :</span>
                        <div class="p-3 bg-[#12141c] rounded-xl border border-white/10 text-xs text-gray-300 italic">
                            <?= e($debt['notes']) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Colonne Droite : Enregistrer un Versement & Historique -->
        <div class="lg:col-span-6 space-y-6">
            
            <!-- Formulaire d'ajout d'acompte (si créance non soldée) -->
            <?php if ($debt['remaining_amount'] > 0): ?>
                <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-emerald-500/30 bg-gradient-to-b from-emerald-500/10 to-transparent space-y-4">
                    <h2 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2 border-b border-white/10 pb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        Enregistrer un Nouveau Versement
                    </h2>

                    <form action="<?= route('admin.debts.payment', ['id' => $debt['id']]) ?>" method="POST" class="space-y-4">
                        <?= csrf_field() ?>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-300 mb-1">Montant Versé (FCFA) *</label>
                                <input type="number" step="100" min="1" max="<?= $debt['remaining_amount'] ?>" name="amount" required 
                                       value="<?= $debt['remaining_amount'] ?>"
                                       class="w-full bg-[#12141c] text-emerald-400 font-mono font-bold px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-base">
                                <span class="text-[10px] text-gray-400 mt-1 block">Max possible : <?= format_price($debt['remaining_amount']) ?></span>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-300 mb-1">Moyen de Règlement *</label>
                                <select name="payment_method" class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                                    <option value="wave">Wave Mobile Money</option>
                                    <option value="especes">Espèces (Caisse)</option>
                                    <option value="orange_money">Orange Money</option>
                                    <option value="virement">Virement Bancaire</option>
                                    <option value="cheque">Chèque</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-300 mb-1">Date du Versement *</label>
                                <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>" required 
                                       class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-300 mb-1">Référence / Note versement</label>
                                <input type="text" name="notes" placeholder="Ex: N° reçu, Transaction Wave..." 
                                       class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-400 hover:from-emerald-400 hover:to-emerald-300 text-black font-extrabold text-xs shadow-lg shadow-emerald-500/20 hover:scale-102 transition-all">
                            Valider le Versement
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="glass-panel p-6 rounded-3xl border border-emerald-500/30 bg-emerald-500/10 text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-400 mx-auto flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="text-base font-black text-emerald-300">Cette créance est intégralement soldée !</h3>
                    <p class="text-xs text-gray-400">Le client a remboursé la totalité des montants dus.</p>
                </div>
            <?php endif; ?>

            <!-- Historique des versements effectués -->
            <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider border-b border-white/10 pb-3 flex items-center justify-between">
                    <span>Historique des Versements Reçus</span>
                    <span class="text-xs text-gray-400 font-normal"><?= count($debt['payments']) ?> paiement(s)</span>
                </h2>

                <?php if (empty($debt['payments'])): ?>
                    <p class="text-xs text-gray-500 py-4 text-center">Aucun versement n'a encore été enregistré sur cette dette.</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($debt['payments'] as $p): ?>
                            <div class="p-3.5 rounded-2xl bg-[#12141c] border border-white/5 flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-mono font-bold text-emerald-400 text-sm">
                                        + <?= format_price($p['amount']) ?>
                                    </div>
                                    <div class="text-[11px] text-gray-400 mt-0.5">
                                        <?= date('d/m/Y', strtotime($p['payment_date'])) ?> • via <strong class="text-white uppercase"><?= e($p['payment_method']) ?></strong>
                                    </div>
                                    <?php if (!empty($p['notes'])): ?>
                                        <div class="text-[10px] text-gray-500 mt-0.5 italic"><?= e($p['notes']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="w-7 h-7 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>

</div>

<?php \App\Core\View::stop(); ?>
