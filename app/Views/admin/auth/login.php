<?php \App\Core\View::start('content'); ?>

<div class="glass-panel p-8 rounded-3xl space-y-6 border border-sky-400/25 shadow-2xl elite-glow">
    <div class="text-center space-y-2">
        <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business" class="w-16 h-16 mx-auto rounded-full ring-2 ring-sky-400/50 shadow-lg shadow-sky-500/25">
        <span class="inline-block px-3 py-1 rounded-full bg-sky-500/15 text-sky-300 text-[10px] font-bold uppercase tracking-wider border border-sky-400/30">
            Espace Administrateur
        </span>
        <h1 class="text-2xl font-black text-white">Élite Business Admin</h1>
        <p class="text-xs text-slate-400">Connectez-vous pour piloter votre boutique, vos ventes et vos créances</p>
    </div>

    <?php if ($ok = flash('success')): ?>
        <div role="status" class="bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <span><?= e($ok) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($err = flash('error')): ?>
        <div role="alert" class="bg-rose-500/10 border border-rose-500/30 text-rose-300 px-4 py-3 rounded-xl text-xs flex items-center justify-between">
            <span><?= e($err) ?></span>
        </div>
    <?php endif; ?>

    <form id="admin-login-form" action="<?= route('admin.login.post') ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label for="admin-email" class="block text-xs font-semibold text-slate-300 mb-1">Email Administrateur *</label>
            <input id="admin-email" type="email" name="email" placeholder="admin@elitebusiness.sn" required class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="admin-password" class="block text-xs font-semibold text-slate-300">Mot de passe *</label>
                <a href="<?= route('password.request') ?>" class="text-[11px] font-semibold text-sky-400 hover:text-sky-300 hover:underline focus:outline-none focus:ring-2 focus:ring-sky-400 rounded">
                    Mot de passe oublié ?
                </a>
            </div>
            <input id="admin-password" type="password" name="password" placeholder="••••••••" required class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <button type="submit" id="btn-admin-login" class="w-full py-3.5 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-extrabold text-sm tracking-wide shadow-lg shadow-sky-500/30 transition-all hover:scale-102 cursor-pointer">
            Connexion au Dashboard
        </button>
    </form>
</div>

<?php \App\Core\View::stop(); ?>
