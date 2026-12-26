<?php \App\Core\View::start('content'); ?>
<div class="max-w-md mx-auto text-center space-y-4 py-16">
    <div class="text-6xl font-black text-gold-400">404</div>
    <h1 class="text-xl font-bold text-white">Page introuvable</h1>
    <p class="text-xs text-gray-400"><?= e($message ?: 'La ressource que vous recherchez semble introuvable ou a été déplacée.') ?></p>
    <a href="<?= route('home') ?>" class="inline-block mt-4 px-6 py-2.5 rounded-full bg-gold-500 text-black font-bold text-xs">
        Retour à l'accueil
    </a>
</div>
<?php \App\Core\View::stop(); ?>
