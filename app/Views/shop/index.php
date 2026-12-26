<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb & Page Title -->
    <div class="mb-8">
        <div class="text-xs text-gray-500 mb-2">
            <a href="<?= route('home') ?>" class="hover:text-gold-400 transition-colors">Accueil</a> &gt; 
            <?php if (!empty($selectedCategory)): ?>
                <a href="<?= route('shop') ?>" class="hover:text-gold-400 transition-colors">Catégories</a> &gt; 
                <span class="text-gold-400 font-semibold"><?= e($selectedCategory['name']) ?></span>
            <?php else: ?>
                <span class="text-gold-400 font-semibold">Catégories</span>
            <?php endif; ?>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white">
                    <?= !empty($selectedCategory) ? e($selectedCategory['name']) : 'Nos Catégories & Produits' ?>
                </h1>
                <p class="text-sm text-gray-400 mt-1">
                    <?php if (!empty($selectedCategory)): ?>
                        <?= $totalCount ?> <?= $totalCount > 1 ? 'articles disponibles' : 'article disponible' ?> dans cet univers
                    <?php else: ?>
                        <?= $totalCount ?> articles multi-univers disponibles en stock à Dakar (Vue 3D interactive)
                    <?php endif; ?>
                </p>
            </div>

            <?php if (!empty($selectedCategory)): ?>
                <a href="<?= route('shop', ['sort' => $currentSort]) ?>" 
                   class="text-xs text-gold-400 hover:text-gold-300 font-semibold flex items-center gap-1.5 self-start sm:self-auto glass-panel px-4 py-2.5 rounded-xl hover:border-gold-400/40 transition-all">
                    <span>Voir tous les produits</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Category Selector Tabs (Tous les produits par défaut ou choix d'une catégorie) -->
    <div class="mb-8">
        <div class="flex items-center gap-2.5 overflow-x-auto pb-2 scrollbar-none">
            <!-- Bouton 'Tous les produits' -->
            <a href="<?= route('shop', array_filter(['sort' => $currentSort !== 'newest' ? $currentSort : null])) ?>" 
               class="px-5 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all flex items-center gap-2 shrink-0 <?= empty($selectedCategory) ? 'bg-gradient-to-r from-gold-500 to-gold-600 text-black font-bold shadow-lg shadow-gold-500/25 scale-102' : 'glass-panel text-gray-300 hover:text-white hover:border-gold-400/40' ?>">
                <span>Tous les produits</span>
                <span class="text-[11px] px-2 py-0.5 rounded-full <?= empty($selectedCategory) ? 'bg-black/20 text-black' : 'bg-white/10 text-gray-400' ?>">
                    <?= $allProductsCount ?? $totalCount ?>
                </span>
            </a>

            <!-- Boutons de chaque catégorie -->
            <?php foreach ($categories as $cat): ?>
                <?php $isActive = (!empty($selectedCategory) && $selectedCategory['slug'] === $cat['slug']); ?>
                <a href="<?= route('category.show', array_filter(['slug' => $cat['slug'], 'sort' => $currentSort !== 'newest' ? $currentSort : null])) ?>" 
                   class="px-5 py-2.5 rounded-xl text-xs font-semibold whitespace-nowrap transition-all flex items-center gap-2 shrink-0 <?= $isActive ? 'bg-gradient-to-r from-gold-500 to-gold-600 text-black font-bold shadow-lg shadow-gold-500/25 scale-102' : 'glass-panel text-gray-300 hover:text-white hover:border-gold-400/40' ?>">
                    <span><?= e($cat['name']) ?></span>
                    <?php if (isset($cat['products_count'])): ?>
                        <span class="text-[11px] px-2 py-0.5 rounded-full <?= $isActive ? 'bg-black/20 text-black' : 'bg-white/10 text-gray-400' ?>">
                            <?= $cat['products_count'] ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Direct Products View (Full-Width, No Sidebar) -->
    <div class="space-y-6">
        
        <!-- Sorting & Summary Bar -->
        <div class="glass-panel p-4 rounded-xl flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <span class="text-gray-400">
                Affichage de <strong class="text-white"><?= count($products) ?></strong> sur <strong class="text-white"><?= $totalCount ?></strong> produits
                <?php if (!empty($selectedCategory)): ?>
                    dans <span class="text-gold-400 font-semibold"><?= e($selectedCategory['name']) ?></span>
                <?php endif; ?>
            </span>
            
            <div class="flex items-center gap-2.5">
                <span class="text-gray-400">Trier par :</span>
                <?php 
                    $sortBaseUrl = !empty($selectedCategory) 
                        ? route('category.show', ['slug' => $selectedCategory['slug']]) 
                        : route('shop');
                    $separator = str_contains($sortBaseUrl, '?') ? '&' : '?';
                ?>
                <select onchange="window.location.href = this.value" class="bg-[#12141c] text-gray-200 border border-white/10 rounded-lg px-3 py-1.5 focus:outline-none focus:border-gold-400 cursor-pointer">
                    <option value="<?= $sortBaseUrl . $separator . 'sort=newest' ?>" <?= $currentSort === 'newest' ? 'selected' : '' ?>>Plus récents</option>
                    <option value="<?= $sortBaseUrl . $separator . 'sort=popular' ?>" <?= $currentSort === 'popular' ? 'selected' : '' ?>>Plus populaires</option>
                    <option value="<?= $sortBaseUrl . $separator . 'sort=price_asc' ?>" <?= $currentSort === 'price_asc' ? 'selected' : '' ?>>Prix : Croissant</option>
                    <option value="<?= $sortBaseUrl . $separator . 'sort=price_desc' ?>" <?= $currentSort === 'price_desc' ? 'selected' : '' ?>>Prix : Décroissant</option>
                </select>
            </div>
        </div>

        <!-- Products Grid (Full 4 columns on large screens) -->
        <?php if (empty($products)): ?>
            <div class="glass-panel p-12 rounded-2xl text-center space-y-4">
                <div class="w-16 h-16 mx-auto rounded-full bg-white/5 flex items-center justify-center text-gray-500">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white">
                    <?= !empty($selectedCategory) ? "Aucun produit dans la catégorie " . e($selectedCategory['name']) . " pour le moment" : "Aucun produit disponible" ?>
                </h3>
                <p class="text-xs text-gray-400 max-w-sm mx-auto">
                    De nouveaux modèles arrivent régulièrement. Découvrez nos autres catégories ou écrivez-nous sur WhatsApp.
                </p>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <a href="<?= route('shop') ?>" class="px-6 py-2.5 rounded-full bg-gold-500 text-black font-semibold text-xs shadow-lg shadow-gold-500/20 hover:scale-105 transition-all">
                        Voir tous les produits
                    </a>
                    <a href="https://wa.me/221774731493?text=Bonjour%20Elite%20Business,%20je%20recherche%20un%20produit" target="_blank" rel="noopener" class="px-6 py-2.5 rounded-full bg-[#25D366]/20 border border-[#25D366]/40 text-[#25D366] hover:bg-[#25D366] hover:text-white font-semibold text-xs transition-all">
                        Demander sur WhatsApp
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($products as $product): ?>
                    <?php include BASE_PATH . '/app/Views/partials/product_card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="flex justify-center items-center gap-2 pt-8">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php 
                            $pageUrl = !empty($selectedCategory) 
                                ? route('category.show', ['slug' => $selectedCategory['slug'], 'page' => $p, 'sort' => $currentSort]) 
                                : route('shop', array_merge($_GET, ['page' => $p]));
                        ?>
                        <a href="<?= $pageUrl ?>" 
                           class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold transition-all <?= $currentPage === $p ? 'bg-gold-500 text-black shadow-lg shadow-gold-500/20' : 'glass-panel text-gray-400 hover:text-white' ?>">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>
</div>

<?php \App\Core\View::stop(); ?>
