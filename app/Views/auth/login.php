<?php \App\Core\View::start('content'); ?>

<div class="max-w-md mx-auto my-12 px-4">
<div class="glass-panel p-8 rounded-3xl space-y-6 border border-sky-400/20 shadow-2xl">
    <div class="text-center space-y-1">
        <h1 class="text-2xl font-extrabold text-white">Connexion Client</h1>
        <p class="text-xs text-slate-400">Accédez à vos commandes, factures et liste de favoris</p>
    </div>

    <?php if ($ok = flash('success')): ?>
        <div role="status" class="bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <?= e($ok) ?>
        </div>
    <?php endif; ?>

    <?php if ($err = flash('error')): ?>
        <div role="alert" class="bg-rose-500/10 border border-rose-500/35 text-rose-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <?= e($err) ?>
        </div>
    <?php endif; ?>

    <form id="login-form" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label for="client-email" class="block text-xs font-semibold text-slate-300 mb-1">Adresse Email *</label>
            <input id="client-email" type="email" name="email" required placeholder="Votre adresse email" class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="client-password" class="block text-xs font-semibold text-slate-300">Mot de passe *</label>
                <a href="<?= route('password.request') ?>" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 hover:underline focus:outline-none focus:ring-2 focus:ring-sky-400 rounded">
                    Mot de passe oublié ?
                </a>
            </div>
            <div class="relative">
                <input id="client-password" type="password" name="password" required placeholder="Mot de passe" class="w-full bg-[#0b1224] text-white pl-4 pr-11 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
                <button type="button"
                        id="toggle-client-password"
                        aria-label="Afficher le mot de passe"
                        aria-pressed="false"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-sky-300 transition-colors focus:outline-none focus:ring-2 focus:ring-sky-400 rounded-r-xl cursor-pointer">
                    <svg class="icon-eye w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg class="icon-eye-off w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" id="btn-login" class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-bold text-sm tracking-wide shadow-lg shadow-sky-500/25 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-300">
            Se connecter
        </button>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('toggle-client-password');
        const input = document.getElementById('client-password');
        if (!btn || !input) return;
        btn.addEventListener('click', () => {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            btn.setAttribute('aria-label', isHidden ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            btn.querySelector('.icon-eye')?.classList.toggle('hidden', isHidden);
            btn.querySelector('.icon-eye-off')?.classList.toggle('hidden', !isHidden);
        });
    });
    </script>

    <div class="pt-4 border-t border-white/10 text-center text-xs text-slate-400">
        Pas encore de compte ? 
        <a href="<?= route('register') ?>" class="text-sky-400 font-semibold hover:underline">Créer un compte</a>
    </div>
</div>
</div>

<?php \App\Core\View::stop(); ?>
