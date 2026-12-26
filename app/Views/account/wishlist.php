<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="<?= route('account') ?>" class="text-xs text-sky-400 hover:underline">&larr; Retour à mon espace</a>
            <h1 class="text-2xl sm:text-3xl font-black text-white mt-1">Mes Favoris</h1>
            <p class="text-xs text-slate-400 mt-1"><?= count($favorites ?? []) ?> article(s) enregistré(s) dans votre liste d'envies.</p>
        </div>
        <a href="<?= route('shop') ?>" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] text-white font-bold text-xs shadow-lg self-start sm:self-auto">
            Explorer la boutique
        </a>
    </div>

    <?php if (empty($favorites)): ?>
        <div class="glass-panel p-12 rounded-3xl text-center space-y-4 border border-white/10">
            <p class="text-sm text-slate-400">Vous n'avez aucun produit dans vos favoris pour le moment.</p>
            <a href="<?= route('shop') ?>" class="inline-block px-6 py-3 rounded-full bg-[#1e82ff] text-white font-bold text-xs">
                Découvrir nos articles 3D
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($favorites as $product): ?>
                <?php include BASE_PATH . '/app/Views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php \App\Core\View::stop(); ?>
