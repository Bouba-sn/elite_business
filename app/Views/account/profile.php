<?php \App\Core\View::start('content'); ?>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">

    <div>
        <a href="<?= route('account') ?>" class="text-xs text-sky-400 hover:underline">&larr; Retour à mon espace</a>
        <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">Mon Profil &amp; Sécurité</h1>
        <p class="text-xs text-slate-400 mt-1">Mettez à jour vos coordonnées de livraison et gérez la sécurité de votre compte.</p>
    </div>

    <div id="profile-alert" class="hidden px-4 py-3 rounded-xl text-xs"></div>

    <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-sky-400/20 space-y-6">
        <form id="profile-update-form" action="<?= route('account.profile.update') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="prof-firstname" class="block text-xs font-semibold text-slate-300 mb-1.5">Prénom *</label>
                    <input id="prof-firstname" type="text" name="firstname" required value="<?= e($user['firstname'] ?? '') ?>"
                           class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
                </div>
                <div>
                    <label for="prof-lastname" class="block text-xs font-semibold text-slate-300 mb-1.5">Nom *</label>
                    <input id="prof-lastname" type="text" name="lastname" required value="<?= e($user['lastname'] ?? '') ?>"
                           class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
                </div>
            </div>

            <div>
                <label for="prof-email" class="block text-xs font-semibold text-slate-300 mb-1.5">Adresse Email</label>
                <input id="prof-email" type="email" value="<?= e($user['email'] ?? '') ?>" disabled
                       class="w-full bg-[#070d1c] text-slate-400 px-4 py-3 rounded-xl border border-white/10 text-sm cursor-not-allowed">
            </div>

            <div>
                <label for="prof-phone" class="block text-xs font-semibold text-slate-300 mb-1.5">Téléphone WhatsApp</label>
                <input id="prof-phone" type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="+221 77 ..."
                       class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
            </div>

            <button type="submit" id="btn-save-profile"
                    class="px-7 py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-extrabold text-sm shadow-lg shadow-sky-500/25 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-300">
                Enregistrer les modifications
            </button>
        </form>

        <div class="pt-5 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-white">Sécurité du mot de passe</h2>
                <p class="text-xs text-slate-400">Besoin de changer votre mot de passe ? Utilisez notre procédure sécurisée.</p>
            </div>
            <a href="<?= route('password.request') ?>"
               class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-sky-500/20 border border-sky-400/30 text-sky-300 font-bold text-xs whitespace-nowrap text-center">
                Réinitialiser mon mot de passe
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('profile-update-form');
    const alertBox = document.getElementById('profile-alert');
    const btn = document.getElementById('btn-save-profile');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        btn.disabled = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            });
            const data = await res.json();
            alertBox.classList.remove('hidden', 'bg-emerald-500/10', 'border-emerald-500/35', 'text-emerald-300', 'bg-rose-500/10', 'border-rose-500/35', 'text-rose-300');
            if (data.success) {
                alertBox.classList.add('bg-emerald-500/10', 'border', 'border-emerald-500/35', 'text-emerald-300');
                alertBox.textContent = data.message || 'Profil mis à jour.';
            } else {
                alertBox.classList.add('bg-rose-500/10', 'border', 'border-rose-500/35', 'text-rose-300');
                alertBox.textContent = data.message || 'Erreur de validation.';
            }
        } catch {
            alertBox.classList.remove('hidden');
            alertBox.classList.add('bg-rose-500/10', 'border', 'border-rose-500/35', 'text-rose-300');
            alertBox.textContent = 'Impossible de contacter le serveur.';
        } finally {
            btn.disabled = false;
        }
    });
});
</script>

<?php \App\Core\View::stop(); ?>
