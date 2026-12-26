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
            <input id="client-email" type="email" name="email" required placeholder="nom@exemple.com" class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="client-password" class="block text-xs font-semibold text-slate-300">Mot de passe *</label>
                <a href="<?= route('password.request') ?>" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 hover:underline focus:outline-none focus:ring-2 focus:ring-sky-400 rounded">
                    Mot de passe oublié ?
                </a>
            </div>
            <input id="client-password" type="password" name="password" required placeholder="••••••••" class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <button type="submit" id="btn-login" class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-bold text-sm tracking-wide shadow-lg shadow-sky-500/25 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-300">
            Se connecter
        </button>
    </form>

    <div class="pt-4 border-t border-white/10 text-center text-xs text-slate-400">
        Pas encore de compte ? 
        <a href="<?= route('register') ?>" class="text-sky-400 font-semibold hover:underline">Créer un compte</a>
    </div>
</div>
</div>

<?php \App\Core\View::stop(); ?>
