<?php \App\Core\View::start('content'); ?>

<div class="glass-panel p-8 rounded-3xl space-y-6">
    <div class="text-center space-y-1">
        <h1 class="text-2xl font-extrabold text-white">Créer un Compte</h1>
        <p class="text-xs text-gray-400">Rejoignez l'univers Elite Business pour commander plus vite</p>
    </div>

    <form id="register-form" class="space-y-4">
        <?= csrf_field() ?>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">Prénom *</label>
                <input type="text" name="firstname" required class="w-full bg-[#12141c] text-white px-3 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-400 mb-1">Nom *</label>
                <input type="text" name="lastname" required class="w-full bg-[#12141c] text-white px-3 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1">Téléphone *</label>
            <input type="tel" name="phone" placeholder="+221 77..." class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1">Adresse Email *</label>
            <input type="email" name="email" required placeholder="nom@exemple.com" class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1">Mot de passe *</label>
            <input type="password" name="password" required placeholder="Au moins 8 caractères (lettre + chiffre)" class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-400 mb-1">Confirmer mot de passe *</label>
            <input type="password" name="password_confirmation" required class="w-full bg-[#12141c] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
        </div>

        <button type="submit" id="btn-register" class="w-full py-3.5 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-bold text-sm tracking-wide shadow-lg shadow-gold-500/20 transition-all hover:scale-102">
            Créer mon compte
        </button>
    </form>

    <div class="pt-4 border-t border-white/10 text-center text-xs text-gray-400">
        Déjà client ? 
        <a href="<?= route('login') ?>" class="text-gold-400 font-semibold hover:underline">Se connecter</a>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
