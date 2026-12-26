<?php \App\Core\View::start('content'); ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-white">Gestion du Catalogue</h2>
            <p class="text-xs text-gray-400">Ajoutez, modifiez ou ajustez le stock de vos équipements</p>
        </div>
        <a href="<?= route('admin.products.create') ?>" class="px-5 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold text-xs shadow-lg shadow-gold-500/20 transition-all flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouveau Produit
        </a>
    </div>

    <div class="glass-panel rounded-3xl overflow-hidden p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-white/10">
                        <th class="pb-3">Produit</th>
                        <th class="pb-3">Catégorie</th>
                        <th class="pb-3">Prix</th>
                        <th class="pb-3">Stock</th>
                        <th class="pb-3">Statut</th>
                        <th class="pb-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php foreach ($products as $p): ?>
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="py-3 flex items-center gap-3">
                                <img src="<?= asset('images/' . ($p['main_image'] ?? 'products/sneakers-3d.png')) ?>" class="w-10 h-10 rounded-lg bg-[#141722] object-contain p-1 shrink-0">
                                <div>
                                    <h4 class="font-bold text-white"><?= e($p['name']) ?></h4>
                                    <span class="text-[10px] text-gray-500 font-mono"><?= e($p['sku']) ?></span>
                                </div>
                            </td>
                            <td class="py-3 text-gray-300"><?= e($p['category_name'] ?? 'Non classé') ?></td>
                            <td class="py-3">
                                <?php if (!empty($p['sale_price'])): ?>
                                    <span class="font-bold text-gold-400 block"><?= format_price($p['sale_price']) ?></span>
                                    <span class="text-[10px] text-gray-500 line-through"><?= format_price($p['price']) ?></span>
                                <?php else: ?>
                                    <span class="font-bold text-white"><?= format_price($p['price']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $p['stock'] <= $p['min_stock'] ? 'bg-rose-500/20 text-rose-400' : 'bg-emerald-500/20 text-emerald-400' ?>">
                                    <?= $p['stock'] ?> en stock
                                </span>
                            </td>
                            <td class="py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $p['status'] === 'published' ? 'text-emerald-400' : 'text-gray-500' ?>">
                                    <?= e($p['status']) ?>
                                </span>
                            </td>
                            <td class="py-3 text-right space-x-2">
                                <a href="<?= route('admin.products.edit', ['id' => $p['id']]) ?>" class="text-gold-400 hover:underline">Modifier</a>
                                <button type="button" class="btn-delete-prod text-rose-400 hover:underline" data-id="<?= $p['id'] ?>">Supprimer</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
