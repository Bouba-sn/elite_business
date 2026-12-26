<?php \App\Core\View::start('content'); ?>
<div class="max-w-md mx-auto text-center space-y-4 py-16">
    <div class="text-6xl font-black text-rose-500">500</div>
    <h1 class="text-xl font-bold text-white">Erreur Serveur</h1>
    <p class="text-xs text-gray-400"><?= e($message ?: 'Une erreur inattendue est survenue. Nos équipes techniques ont été notifiées.') ?></p>
    <a href="<?= route('home') ?>" class="inline-block mt-4 px-6 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-xs">
        Retour à l'accueil
    </a>
</div>
<?php \App\Core\View::stop(); ?>
