<div class="max-w-md mx-auto text-center py-20 px-4">
    <div class="text-6xl font-black text-sky-400 mb-4">429</div>
    <h1 class="text-2xl font-bold text-white mb-2">Trop de tentatives</h1>
    <p class="text-xs text-slate-400 mb-6"><?= e($message ?: 'Vous avez effectué trop de requêtes en peu de temps. Veuillez patienter quelques instants avant de réessayer.') ?></p>
    <a href="<?= route('home') ?>" class="inline-block px-6 py-2.5 rounded-full bg-[#1e82ff] text-white font-bold text-xs hover:bg-[#3391ff] transition-all">
        Retour à l'accueil
    </a>
</div>
