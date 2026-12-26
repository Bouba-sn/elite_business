<?php \App\Core\View::start('content'); ?>

<div class="glass-panel p-8 rounded-3xl space-y-6 border border-sky-400/25 shadow-2xl elite-glow">
    <div class="text-center space-y-1.5">
        <span class="inline-block px-3 py-1 rounded-full bg-sky-500/15 text-sky-300 text-[10px] font-bold uppercase tracking-wider border border-sky-400/30">
            Sécurité du compte
        </span>
        <h1 class="text-2xl font-black text-white">Nouveau mot de passe</h1>
        <p class="text-xs text-slate-400">
            Compte concerné : <strong class="text-sky-300"><?= e($email ?? '') ?></strong>
        </p>
    </div>

    <?php if ($err = flash('error')): ?>
        <div role="alert" class="bg-rose-500/10 border border-rose-500/35 text-rose-300 px-4 py-3 rounded-xl text-xs leading-relaxed">
            <?= e($err) ?>
        </div>
    <?php endif; ?>

    <form action="<?= route('password.update') ?>" method="POST" class="space-y-4" id="reset-password-form">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
        <input type="hidden" name="email" value="<?= e($email ?? '') ?>">

        <div>
            <label for="new-password" class="block text-xs font-semibold text-slate-300 mb-1.5">
                Nouveau mot de passe *
            </label>
            <input id="new-password"
                   type="password"
                   name="password"
                   required
                   minlength="8"
                   autocomplete="new-password"
                   placeholder="Au moins 8 caractères (lettre + chiffre)"
                   class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <div>
            <label for="confirm-password" class="block text-xs font-semibold text-slate-300 mb-1.5">
                Confirmer le nouveau mot de passe *
            </label>
            <input id="confirm-password"
                   type="password"
                   name="password_confirmation"
                   required
                   minlength="8"
                   autocomplete="new-password"
                   placeholder="Répétez votre mot de passe"
                   class="w-full bg-[#0b1224] text-white px-4 py-3 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
        </div>

        <!-- Checklist temps réel de la politique de complexité -->
        <div class="rounded-2xl bg-[#071026]/80 border border-white/10 p-3.5 space-y-1.5 text-[11px]">
            <div class="font-bold text-slate-300 mb-1">Exigences du mot de passe :</div>
            <div id="rule-len" class="text-slate-400 flex items-center gap-2"><span>○</span> Au moins 8 caractères</div>
            <div id="rule-letter" class="text-slate-400 flex items-center gap-2"><span>○</span> Au moins une lettre (A-Z)</div>
            <div id="rule-digit" class="text-slate-400 flex items-center gap-2"><span>○</span> Au moins un chiffre (0-9)</div>
            <div id="rule-match" class="text-slate-400 flex items-center gap-2"><span>○</span> Confirmation identique</div>
        </div>

        <button type="submit"
                class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-extrabold text-sm tracking-wide shadow-lg shadow-sky-500/30 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-300">
            Enregistrer le nouveau mot de passe
        </button>
    </form>

    <div class="pt-4 border-t border-white/10 text-center text-xs text-slate-400">
        <a href="<?= route('login') ?>" class="text-sky-400 font-semibold hover:underline">
            Retour à la connexion
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pwd = document.getElementById('new-password');
    const conf = document.getElementById('confirm-password');
    const setRule = (id, ok, text) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.className = ok ? 'text-emerald-400 flex items-center gap-2 font-semibold' : 'text-slate-400 flex items-center gap-2';
        el.innerHTML = `<span>${ok ? '✓' : '○'}</span> ${text}`;
    };
    const check = () => {
        const v = pwd?.value || '';
        const c = conf?.value || '';
        setRule('rule-len', v.length >= 8, 'Au moins 8 caractères');
        setRule('rule-letter', /[A-Za-z]/.test(v), 'Au moins une lettre (A-Z)');
        setRule('rule-digit', /\d/.test(v), 'Au moins un chiffre (0-9)');
        setRule('rule-match', v.length > 0 && v === c, 'Confirmation identique');
    };
    pwd?.addEventListener('input', check);
    conf?.addEventListener('input', check);
});
</script>

<?php \App\Core\View::stop(); ?>
