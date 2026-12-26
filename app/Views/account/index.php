<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <?php 
        $isAdminUser = admin_auth() || (!empty($user['email']) && \App\Core\Database::fetch('SELECT id FROM admins WHERE email = ? AND is_active = 1', [$user['email']]));
    ?>
    <?php if ($isAdminUser): ?>
        <!-- Admin Privilege Banner -->
        <div class="glass-panel p-6 rounded-3xl border-2 border-gold-500/50 bg-gradient-to-r from-gold-500/10 via-gold-500/5 to-transparent flex flex-col md:flex-row items-center justify-between gap-4 shadow-xl shadow-gold-500/10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gold-500 text-black flex items-center justify-center font-bold shadow-lg shadow-gold-500/30">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-black text-white">Compte Administrateur Détecté</h2>
                    <p class="text-xs text-gray-300 mt-0.5">Vous avez les droits de gestion : Ajouter des produits, catégories, designs de customisation, commandes et caisse.</p>
                </div>
            </div>
            <a href="<?= route('admin.dashboard') ?>" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-extrabold text-xs shadow-lg shadow-gold-500/25 hover:scale-105 transition-all flex items-center gap-2 whitespace-nowrap">
                <span>Accéder au Panneau d'Administration</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    <?php endif; ?>
    
    <!-- User Welcome Header -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-gold-500 to-gold-400 text-black flex items-center justify-center font-black text-2xl shadow-xl shadow-gold-500/20">
                <?= strtoupper(substr($user['firstname'], 0, 1)) ?>
            </div>
            <div>
                <h1 class="text-2xl font-extrabold text-white"><?= e($user['firstname']) ?> <?= e($user['lastname']) ?></h1>
                <p class="text-xs text-gray-400 mt-0.5">Membre Elite Business depuis <?= date('m/Y', strtotime($user['created_at'])) ?></p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="<?= route('account.orders') ?>" class="px-4 py-2 rounded-full bg-white/5 hover:bg-sky-500/20 text-slate-200 hover:text-sky-300 text-xs font-semibold border border-white/10 transition-colors">
                Mes Commandes
            </a>
            <a href="<?= route('wishlist') ?>" class="px-4 py-2 rounded-full bg-white/5 hover:bg-sky-500/20 text-slate-200 hover:text-sky-300 text-xs font-semibold border border-white/10 transition-colors">
                Mes Favoris
            </a>
            <a href="<?= route('account.profile') ?>" class="px-4 py-2 rounded-full bg-white/5 hover:bg-sky-500/20 text-slate-200 hover:text-sky-300 text-xs font-semibold border border-white/10 transition-colors">
                Mon Profil
            </a>
            <form action="<?= route('logout') ?>" method="POST">
                <?= csrf_field() ?>
                <button type="submit" class="px-5 py-2 rounded-full bg-white/5 hover:bg-rose-500/20 text-gray-300 hover:text-rose-400 text-xs font-semibold border border-white/10 transition-colors cursor-pointer">
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="glass-panel p-6 rounded-2xl">
            <span class="text-xs text-gray-400 uppercase font-semibold">Total Commandes</span>
            <div class="text-3xl font-black text-white mt-1"><?= $ordersCount ?></div>
        </div>
        <div class="glass-panel p-6 rounded-2xl">
            <span class="text-xs text-gray-400 uppercase font-semibold">Dépenses Réalisées</span>
            <div class="text-3xl font-black text-gold-400 mt-1"><?= format_price($totalSpent) ?></div>
        </div>
        <div class="glass-panel p-6 rounded-2xl">
            <span class="text-xs text-gray-400 uppercase font-semibold">Produits Favoris</span>
            <div class="text-3xl font-black text-white mt-1"><?= $favoritesCount ?></div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="glass-panel p-6 sm:p-8 rounded-3xl space-y-4">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h2 class="font-bold text-white text-base">Historique des Commandes</h2>
            <a href="<?= route('account.orders') ?>" class="text-xs text-gold-400 hover:underline">Voir l'historique complet</a>
        </div>

        <?php if (empty($recentOrders)): ?>
            <p class="text-xs text-gray-500 py-4 text-center">Vous n'avez pas encore passé de commande sur notre boutique.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-400 border-b border-white/5">
                            <th class="pb-3">Numéro</th>
                            <th class="pb-3">Date</th>
                            <th class="pb-3">Total</th>
                            <th class="pb-3">Statut</th>
                            <th class="pb-3 text-right">Détails</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach ($recentOrders as $ro): ?>
                            <tr>
                                <td class="py-3 font-mono font-bold text-white"><?= e($ro['order_number']) ?></td>
                                <td class="py-3 text-gray-400"><?= date('d/m/Y', strtotime($ro['created_at'])) ?></td>
                                <td class="py-3 font-extrabold text-gold-400"><?= format_price($ro['total']) ?></td>
                                <td class="py-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $ro['status'] === 'confirmed' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-amber-500/20 text-amber-400' ?>">
                                        <?= e($ro['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="<?= route('account.order_detail', ['orderNumber' => $ro['order_number']]) ?>" class="text-gold-400 hover:underline">Voir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php \App\Core\View::stop(); ?>
