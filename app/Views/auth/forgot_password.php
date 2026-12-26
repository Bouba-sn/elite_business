<?php \App\Core\View::start('content'); ?>

<div class="glass-panel p-8 rounded-3xl space-y-6 border border-sky-400/25 shadow-2xl elite-glow">
    <div class="text-center space-y-1.5">
        <span class="inline-block px-3 py-1 rounded-full bg-sky-500/15 text-sky-300 text-[10px] font-bold uppercase tracking-wider border border-sky-400/30">
            Récupération sécurisée
        </span>
        <h1 class="text-2xl font-black text-white">Mot de passe oublié</h1>
        <p class="text-xs text-slate-400 leading-relaxed">
            Saisissez l'adresse email de votre compte client ou administrateur pour recevoir un lien de réinitialisation sécurisé.
        </p>
    </div>

    <?php if ($err = flash('error')): ?>
        <div role="alert" class="bg-rose-500/10 border border-rose-500/35 text-rose-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <?= e($err) ?>
        </div>
    <?php endif; ?>

    <?php if ($ok = flash('success')): ?>
        <div role="status" class="bg-emerald-500/10 border border-emerald-500/35 text-emerald-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <?= e($ok) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($devResetUrl)): ?>
        <div class="bg-sky-500/10 border border-sky-400/40 text-sky-200 p-4 rounded-2xl text-xs space-y-2">
            <p class="font-bold text-sky-300 uppercase tracking-wider text-[10px]">
                Environnement Local (SMTP non configuré)
            </p>
            <p class="text-slate-300 leading-relaxed">
                Le serveur mail local n'étant pas actif, utilisez ce lien temporaire (valable 30 min) pour réinitialiser votre mot de passe :
            </p>
            <a href="<?= e($devResetUrl) ?>"
               class="inline-flex items-center justify-center w-full py-2.5 px-4 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-bold text-xs transition-colors focus:outline-none focus:ring-2 focus:ring-sky-300">
                Ouvrir le lien de réinitialisation &rarr;
            </a>
        </div>
    <?php endif; ?>

    <form action="<?= route('password.email') ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label for="forgot-email" class="block text-xs font-semibold text-slate-300 mb-1.5">
                Adresse Email *
            </label>
            <input id="forgot-email"
                   type="email"
                   name="email"
                   required
                   autocomplete="email"
                   placeholder="nom@exemple.com"
                   class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <button type="submit"
                class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-extrabold text-sm tracking-wide shadow-lg shadow-sky-500/30 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-300">
            Envoyer le lien de réinitialisation
        </button>
    </form>

    <!-- Politique de sécurité mot de passe oublié -->
    <div class="rounded-2xl bg-[#071026]/80 border border-white/10 p-4 space-y-2">
        <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-sky-400">
            Politique de sécurité
        </h2>
        <ul class="space-y-1.5 text-[11px] text-slate-300 leading-relaxed">
            <li>• Jeton cryptographique 256 bits stocké chiffré (SHA-256), strictement <strong>à usage unique</strong>.</li>
            <li>• Validité limitée à <strong>30 minutes</strong> ; expiration et purge automatiques.</li>
            <li>• Limitation anti-abus : <strong>3 demandes maximum</strong> par tranche de 15 minutes.</li>
            <li>• Déconnexion automatique de toutes les anciennes sessions après changement.</li>
        </ul>
        <p class="pt-1 text-[11px] text-slate-400">
            Besoin d'aide ? Contactez le support sur
            <a href="<?= whatsapp_url('Bonjour Élite Business, j\'ai besoin d\'aide pour récupérer mon compte.') ?>"
               target="_blank" rel="noopener"
               class="text-sky-400 font-semibold hover:underline">WhatsApp (+221 77 473 14 93)</a>.
        </p>
    </div>

    <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
        <a href="<?= route('login') ?>" class="text-sky-400 font-semibold hover:underline focus:outline-none focus:ring-2 focus:ring-sky-400 rounded">
            &larr; Connexion client
        </a>
        <a href="<?= route('admin.login') ?>" class="text-slate-400 hover:text-sky-300 transition-colors focus:outline-none focus:ring-2 focus:ring-sky-400 rounded">
            Espace Admin
        </a>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
