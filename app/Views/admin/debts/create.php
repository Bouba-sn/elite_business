<?php \App\Core\View::start('content'); ?>

<div class="max-w-4xl mx-auto space-y-6">

    <!-- En-tête -->
    <div class="flex items-center justify-between">
        <div>
            <a href="<?= route('admin.debts') ?>" class="text-xs text-gold-400 hover:underline flex items-center gap-1 mb-2">
                &larr; Retour à la liste des créances
            </a>
            <h1 class="text-2xl sm:text-3xl font-black text-white">Enregistrer une Nouvelle Créance</h1>
            <p class="text-xs text-gray-400 mt-1">Crédit accordé à un client ou une entreprise avec suivi de paiement.</p>
        </div>
        <div class="text-right">
            <span class="text-xs text-gray-400 block">N° Dossier généré</span>
            <span class="text-base font-mono font-black text-gold-400 bg-gold-400/10 px-3 py-1 rounded-xl border border-gold-400/20">
                <?= e($debtNumber) ?>
            </span>
        </div>
    </div>

    <!-- Formulaire -->
    <form action="<?= route('admin.debts.store') ?>" method="POST" class="glass-panel p-8 rounded-3xl border border-white/10 space-y-6 shadow-2xl">
        <?= csrf_field() ?>

        <div class="border-b border-white/10 pb-4">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-gold-400 text-black flex items-center justify-center text-xs font-bold">1</span>
                Informations du Débiteur (Client / Entreprise)
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Nom complet ou Raison Sociale *</label>
                <input type="text" name="customer_name" required placeholder="Ex: Moussa Diop, SARL Tech..." 
                       class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Téléphone (WhatsApp de préférence) *</label>
                <input type="tel" name="customer_phone" required placeholder="Ex: 77 473 14 93 ou 78..." 
                       class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Adresse physique ou Repères (Optionnel)</label>
                <input type="text" name="customer_address" placeholder="Ex: Cité Keur Gorgui, Almadies, Thiès..." 
                       class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>
        </div>

        <div class="border-b border-white/10 pb-4 pt-4">
            <h2 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-gold-400 text-black flex items-center justify-center text-xs font-bold">2</span>
                Objet de la Dette & Montants
            </h2>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-300 mb-1.5">Désignation des Matériels ou Prestations *</label>
            <textarea name="description" rows="2" required placeholder="Ex: 1x MacBook Pro 14 M3 + 1x Souris Logitech MX Master 3S" 
                      class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm"></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Montant Total Dû (FCFA) *</label>
                <input type="number" step="100" min="1" id="total_amount" name="total_amount" required placeholder="Ex: 850000" 
                       class="w-full bg-[#12141c] text-white font-mono font-bold px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-base">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Acompte Versé Immédiatement</label>
                <input type="number" step="100" min="0" id="initial_payment" name="initial_payment" value="0" placeholder="0" 
                       class="w-full bg-[#12141c] text-emerald-400 font-mono font-bold px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-base">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Moyen de règlement acompte</label>
                <select name="payment_method" class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    <option value="wave">Wave Mobile Money</option>
                    <option value="especes">Espèces (Caisse)</option>
                    <option value="orange_money">Orange Money</option>
                    <option value="virement">Virement Bancaire</option>
                    <option value="cheque">Chèque</option>
                </select>
            </div>
        </div>

        <!-- Calcul dynamique en direct du reste à payer -->
        <div class="p-4 rounded-2xl bg-[#0b0e18] border border-white/10 flex items-center justify-between">
            <div>
                <span class="text-xs text-gray-400 block">Reste à payer calculé :</span>
                <span class="text-xs text-gray-500">Montant total - Acompte immédiat</span>
            </div>
            <div class="text-2xl font-black font-mono text-rose-400" id="display_remaining">
                0 FCFA
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Date limite d'échéance convenue</label>
                <input type="date" name="due_date" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" 
                       class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1.5">Observations / Garanties déposées</label>
                <input type="text" name="notes" placeholder="Ex: Copie CNI laissée, accord paiement fin de mois..." 
                       class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>
        </div>

        <div class="pt-6 border-t border-white/10 flex items-center justify-end gap-4">
            <a href="<?= route('admin.debts') ?>" class="px-6 py-3 rounded-xl bg-white/5 hover:bg-white/10 text-gray-300 text-xs font-bold transition-all">
                Annuler
            </a>
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-400 hover:from-amber-400 hover:to-amber-300 text-black font-black text-sm shadow-xl shadow-amber-500/20 hover:scale-102 transition-all">
                Enregistrer la Créance
            </button>
        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const totalInput = document.getElementById('total_amount');
    const initialInput = document.getElementById('initial_payment');
    const remainingEl = document.getElementById('display_remaining');

    function updateRemaining() {
        const total = parseFloat(totalInput.value || 0);
        const initial = parseFloat(initialInput.value || 0);
        const rem = Math.max(0, total - initial);
        remainingEl.textContent = rem.toLocaleString('fr-FR') + ' FCFA';
        remainingEl.className = rem > 0 
            ? 'text-2xl font-black font-mono text-rose-400' 
            : 'text-2xl font-black font-mono text-emerald-400';
    }

    totalInput.addEventListener('input', updateRemaining);
    initialInput.addEventListener('input', updateRemaining);
    updateRemaining();
});
</script>

<?php \App\Core\View::stop(); ?>
