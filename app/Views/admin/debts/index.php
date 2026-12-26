<?php \App\Core\View::start('content'); ?>

<div class="space-y-8">
    
    <!-- EN-TÊTE DU MODULE DE GESTION DES CRÉANCES -->
    <div class="glass-panel p-6 rounded-3xl border border-white/10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-gradient-to-r from-amber-500/10 via-white/5 to-transparent shadow-xl">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="text-xs px-2.5 py-0.5 rounded-full bg-amber-400/20 text-amber-400 border border-amber-400/30 font-bold uppercase tracking-wider">Comptabilité & Trésorerie</span>
                <span class="text-xs text-gray-400">• Carnet de Crédit Clients</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">Gestion des Créances & Dettes</h1>
            <p class="text-xs text-gray-400 mt-1">Suivez les encours clients, enregistrez les acomptes et relancez sur WhatsApp en 1 clic.</p>
        </div>
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <a href="<?= route('admin.debts.create') ?>" 
               class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500 hover:from-amber-400 hover:to-amber-300 text-black font-black text-sm shadow-xl shadow-amber-500/25 hover:scale-105 transition-all flex items-center justify-center gap-2 border border-amber-300/40">
                <span class="text-lg leading-none">+</span>
                <span>Enregistrer une Créance</span>
            </a>
        </div>
    </div>

    <!-- KPIS & STATISTIQUES FINANCIÈRES DES CRÉANCES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- 1. Reste à Recouvrer (Actif) -->
        <div class="glass-panel p-6 rounded-3xl border-l-4 border-l-rose-500 bg-gradient-to-br from-rose-500/10 to-transparent">
            <span class="text-xs text-rose-400 font-extrabold uppercase tracking-wider block">Reste à Recouvrer (Dettes)</span>
            <div class="text-2xl sm:text-3xl font-black text-rose-300 font-mono mt-1"><?= format_price($stats['total_remaining']) ?></div>
            <div class="flex items-center justify-between text-[11px] text-gray-400 mt-2 pt-2 border-t border-white/5">
                <span>Créances actives :</span>
                <strong class="text-white"><?= $stats['count_unpaid'] + $stats['count_partial'] ?> client(s)</strong>
            </div>
        </div>

        <!-- 2. Total Déjà Encaissé / Recouvré -->
        <div class="glass-panel p-6 rounded-3xl border-l-4 border-l-emerald-400 bg-gradient-to-br from-emerald-500/10 to-transparent">
            <span class="text-xs text-emerald-400 font-extrabold uppercase tracking-wider block">Total Déjà Recouvré</span>
            <div class="text-2xl sm:text-3xl font-black text-emerald-400 font-mono mt-1"><?= format_price($stats['total_paid']) ?></div>
            <div class="flex items-center justify-between text-[11px] text-gray-400 mt-2 pt-2 border-t border-white/5">
                <span>Taux de recouvrement :</span>
                <strong class="text-emerald-300 font-bold"><?= $stats['recovery_rate'] ?>%</strong>
            </div>
        </div>

        <!-- 3. Montant Total Prêté / Créances Émises -->
        <div class="glass-panel p-6 rounded-3xl border-l-4 border-l-amber-400">
            <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider block">Total Crédits Accordés</span>
            <div class="text-2xl font-black text-white font-mono mt-1"><?= format_price($stats['total_debts']) ?></div>
            <div class="flex items-center justify-between text-[11px] text-gray-400 mt-2 pt-2 border-t border-white/5">
                <span>Dossiers enregistrés :</span>
                <strong class="text-white"><?= $stats['count_total'] ?> dossiers</strong>
            </div>
        </div>

        <!-- 4. Alertes Échéances Dépassées -->
        <div class="glass-panel p-6 rounded-3xl border-l-4 <?= $stats['count_overdue'] > 0 ? 'border-l-amber-400 bg-amber-500/10' : 'border-l-gray-600' ?>">
            <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider block">Échéances Dépassées</span>
            <div class="text-2xl font-black <?= $stats['count_overdue'] > 0 ? 'text-amber-300' : 'text-gray-400' ?> mt-1">
                <?= $stats['count_overdue'] ?> en retard
            </div>
            <div class="flex items-center justify-between text-[11px] text-gray-400 mt-2 pt-2 border-t border-white/5">
                <span>Créances soldées :</span>
                <strong class="text-emerald-400"><?= $stats['count_paid'] ?> soldée(s)</strong>
            </div>
        </div>

    </div>

    <!-- BARRE DE RECHERCHE ET FILTRES D'ÉTAT -->
    <div class="glass-panel p-5 rounded-3xl border border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
        
        <!-- Onglets Filtres -->
        <div class="flex items-center gap-2 overflow-x-auto w-full md:w-auto pb-1 md:pb-0">
            <a href="<?= route('admin.debts') ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= empty($currentStatus) && !$isOverdue ? 'bg-gold-500 text-black shadow-md shadow-gold-500/20' : 'bg-white/5 text-gray-300 hover:bg-white/10' ?>">
                Toutes (<?= $stats['count_total'] ?>)
            </a>
            <a href="<?= route('admin.debts', ['status' => 'unpaid']) ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $currentStatus === 'unpaid' ? 'bg-rose-500 text-white shadow-md' : 'bg-white/5 text-gray-300 hover:bg-white/10' ?>">
                Non payées (<?= $stats['count_unpaid'] ?>)
            </a>
            <a href="<?= route('admin.debts', ['status' => 'partial']) ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $currentStatus === 'partial' ? 'bg-amber-500 text-black shadow-md' : 'bg-white/5 text-gray-300 hover:bg-white/10' ?>">
                Acomptes versés (<?= $stats['count_partial'] ?>)
            </a>
            <a href="<?= route('admin.debts', ['status' => 'paid']) ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $currentStatus === 'paid' ? 'bg-emerald-500 text-white shadow-md' : 'bg-white/5 text-gray-300 hover:bg-white/10' ?>">
                Soldées (<?= $stats['count_paid'] ?>)
            </a>
            <a href="<?= route('admin.debts', ['overdue' => '1']) ?>" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap <?= $isOverdue ? 'bg-red-600 text-white shadow-md' : 'bg-white/5 text-red-300 hover:bg-white/10' ?>">
                En retard (<?= $stats['count_overdue'] ?>)
            </a>
        </div>

        <!-- Formulaire de Recherche -->
        <form action="<?= route('admin.debts') ?>" method="GET" class="flex items-center gap-2 w-full md:w-80">
            <?php if (!empty($currentStatus)): ?>
                <input type="hidden" name="status" value="<?= e($currentStatus) ?>">
            <?php endif; ?>
            <div class="relative flex-1">
                <input type="text" name="search" value="<?= e($currentSearch ?? '') ?>" placeholder="Rechercher client, tél, n°..." 
                       class="w-full bg-[#12141c] text-xs text-white placeholder-gray-500 pl-9 pr-3 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="px-3.5 py-2.5 bg-white/10 hover:bg-gold-500 hover:text-black text-white rounded-xl text-xs font-bold transition-all">
                Filtrer
            </button>
            <?php if (!empty($currentSearch) || !empty($currentStatus) || $isOverdue): ?>
                <a href="<?= route('admin.debts') ?>" class="p-2.5 bg-white/5 hover:bg-white/10 text-gray-400 rounded-xl text-xs" title="Réinitialiser">
                    &times;
                </a>
            <?php endif; ?>
        </form>

    </div>

    <!-- TABLEAU DES CRÉANCES CLIENTS -->
    <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-white/10 uppercase text-[10px] tracking-wider">
                        <th class="pb-3.5">N° Dossier</th>
                        <th class="pb-3.5">Client & Contact</th>
                        <th class="pb-3.5">Objet / Matériel</th>
                        <th class="pb-3.5">Montant Total</th>
                        <th class="pb-3.5">Déjà Versé</th>
                        <th class="pb-3.5">Reste à Payer</th>
                        <th class="pb-3.5">Échéance</th>
                        <th class="pb-3.5">Statut</th>
                        <th class="pb-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($debts)): ?>
                        <tr>
                            <td colspan="9" class="py-12 text-center text-gray-500 space-y-2">
                                <svg class="w-10 h-10 mx-auto text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm font-semibold text-gray-400">Aucune créance trouvée avec ces critères.</p>
                                <p class="text-xs text-gray-500">Toutes les dettes sont à jour ou aucun résultat ne correspond à votre recherche.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($debts as $d): ?>
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-4 font-mono font-bold text-white whitespace-nowrap">
                                    <a href="<?= route('admin.debts.show', ['id' => $d['id']]) ?>" class="hover:text-gold-400 transition-colors">
                                        <?= e($d['debt_number']) ?>
                                    </a>
                                </td>
                                <td class="py-4">
                                    <div class="font-bold text-white"><?= e($d['customer_name']) ?></div>
                                    <div class="flex items-center gap-1.5 text-[11px] text-gray-400 mt-0.5">
                                        <svg class="w-3 h-3 text-gold-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span><?= e($d['customer_phone']) ?></span>
                                    </div>
                                </td>
                                <td class="py-4 text-gray-300 max-w-xs truncate" title="<?= e($d['description']) ?>">
                                    <?= e($d['description']) ?>
                                </td>
                                <td class="py-4 font-mono font-bold text-white whitespace-nowrap">
                                    <?= format_price($d['total_amount']) ?>
                                </td>
                                <td class="py-4 font-mono text-emerald-400 whitespace-nowrap">
                                    <?= format_price($d['paid_amount']) ?>
                                    <?php if ($d['payments_count'] > 0): ?>
                                        <span class="text-[10px] text-gray-500">(<?= $d['payments_count'] ?> vers.)</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 font-mono font-extrabold whitespace-nowrap <?= $d['remaining_amount'] > 0 ? 'text-rose-400' : 'text-gray-500' ?>">
                                    <?= format_price($d['remaining_amount']) ?>
                                </td>
                                <td class="py-4 whitespace-nowrap">
                                    <?php if (!empty($d['due_date'])): ?>
                                        <span class="block <?= $d['is_overdue'] ? 'text-rose-400 font-bold' : 'text-gray-300' ?>">
                                            <?= date('d/m/Y', strtotime($d['due_date'])) ?>
                                        </span>
                                        <?php if ($d['is_overdue']): ?>
                                            <span class="text-[9px] px-1.5 py-0.2 rounded bg-rose-500/20 text-rose-300 font-extrabold border border-rose-500/30">En retard</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-gray-500 italic">Non spécifiée</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 whitespace-nowrap">
                                    <?php if ($d['status'] === 'paid'): ?>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                            Soldé
                                        </span>
                                    <?php elseif ($d['status'] === 'partial'): ?>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                            Partiel
                                        </span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-rose-500/20 text-rose-400 border border-rose-500/30">
                                            Non payé
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 text-right whitespace-nowrap space-x-2">
                                    <!-- Bouton Détail & Versement -->
                                    <a href="<?= route('admin.debts.show', ['id' => $d['id']]) ?>" 
                                       class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-gold-500 hover:text-black font-bold text-xs text-white transition-all inline-flex items-center gap-1">
                                        <span>Détail / Verser</span>
                                    </a>

                                    <!-- Relance WhatsApp 1-Clic -->
                                    <?php if ($d['remaining_amount'] > 0): ?>
                                        <?php 
                                            $cleanPh = preg_replace('/\D/', '', $d['customer_phone']);
                                            if (!str_starts_with($cleanPh, '221') && strlen($cleanPh) === 9) $cleanPh = '221' . $cleanPh;
                                            $msg = "Bonjour {$d['customer_name']}, rappel amical d'Elite Business pour votre créance {$d['debt_number']} (reste : " . format_price($d['remaining_amount']) . "). Lien Wave pour règlement : " . wave_payment_url();
                                        ?>
                                        <a href="https://wa.me/<?= $cleanPh ?>?text=<?= urlencode($msg) ?>" 
                                           target="_blank" rel="noopener"
                                           class="p-1.5 rounded-xl bg-[#25D366]/20 hover:bg-[#25D366] text-[#25D366] hover:text-white transition-all inline-flex items-center justify-center border border-[#25D366]/30"
                                           title="Relancer sur WhatsApp avec le lien Wave">
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                        </a>
                                    <?php endif; ?>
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
