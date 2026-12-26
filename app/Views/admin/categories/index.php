<?php \App\Core\View::start('content'); ?>

<div class="space-y-6">

    <!-- En-tête de la page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Gestion des Catégories</h2>
            <p class="text-xs text-gray-400">Organisez vos familles de produits (Ordinateurs, Gaming, Écrans, Accessoires...)</p>
        </div>
        <button type="button" onclick="openCreateModal()" class="px-5 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold text-xs shadow-lg shadow-gold-500/20 transition-all flex items-center gap-1.5 self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>Nouvelle Catégorie</span>
        </button>
    </div>

    <!-- Flash message -->
    <?php if (flash('success')): ?>
        <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-2xl text-xs flex items-center justify-between">
            <span><?= e(flash('success')) ?></span>
        </div>
    <?php endif; ?>
    <?php if (flash('error')): ?>
        <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 px-4 py-3 rounded-2xl text-xs flex items-center justify-between">
            <span><?= e(flash('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Tableau des catégories -->
    <div class="glass-panel rounded-3xl overflow-hidden p-6 border border-white/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 border-b border-white/10 uppercase font-semibold text-[11px] tracking-wider">
                        <th class="pb-3.5">Nom de la Catégorie</th>
                        <th class="pb-3.5">Slug (Lien URL)</th>
                        <th class="pb-3.5">Produits rattachés</th>
                        <th class="pb-3.5">Ordre</th>
                        <th class="pb-3.5">Statut</th>
                        <th class="pb-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    <?php if (empty($categories)): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-500">Aucune catégorie pour le moment. Cliquez sur « Nouvelle Catégorie » pour en créer une.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-4 font-bold text-white flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full <?= $cat['is_active'] ? 'bg-emerald-400' : 'bg-gray-600' ?>"></span>
                                    <span><?= e($cat['name']) ?></span>
                                </td>
                                <td class="py-4 text-gray-400 font-mono text-[11px]">
                                    /categorie/<?= e($cat['slug']) ?>
                                </td>
                                <td class="py-4">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $cat['products_count'] > 0 ? 'bg-gold-500/20 text-gold-400 border border-gold-400/30' : 'bg-white/5 text-gray-400' ?>">
                                        <?= $cat['products_count'] ?> produit<?= $cat['products_count'] > 1 ? 's' : '' ?>
                                    </span>
                                </td>
                                <td class="py-4 text-gray-400">
                                    <?= $cat['display_order'] ?>
                                </td>
                                <td class="py-4">
                                    <span class="px-2.5 py-0.5 rounded text-[10px] font-bold uppercase <?= $cat['is_active'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' ?>">
                                        <?= $cat['is_active'] ? 'Actif' : 'Inactif' ?>
                                    </span>
                                </td>
                                <td class="py-4 text-right space-x-3">
                                    <button type="button" 
                                            onclick='openEditModal(<?= json_encode($cat, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                            class="text-gold-400 hover:text-gold-300 font-semibold cursor-pointer hover:underline">
                                        Modifier
                                    </button>
                                    <form action="<?= route('admin.categories.destroy', ['id' => $cat['id']]) ?>" method="POST" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold cursor-pointer hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Création de Catégorie -->
<div id="modal-create-cat" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-[#12141c] border border-white/10 rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl relative">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="text-base font-bold text-white">
                Ajouter une Nouvelle Catégorie
            </h3>
            <button type="button" onclick="closeCreateModal()" class="text-gray-400 hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form action="<?= route('admin.categories.store') ?>" method="POST" class="space-y-4 text-xs">
            <?= csrf_field() ?>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Nom de la Catégorie *</label>
                <input type="text" name="name" required placeholder="Ex: Casques & Audio, Composants PC..." 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Slug URL (Optionnel - généré automatiquement si vide)</label>
                <input type="text" name="slug" placeholder="ex: casques-audio" 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Description (Optionnelle)</label>
                <textarea name="description" rows="2" placeholder="Brève présentation des produits de cette catégorie..." 
                          class="w-full bg-[#181b26] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Ordre d'affichage</label>
                    <input type="number" name="display_order" value="0" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-gray-300">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-gold-500 focus:ring-0">
                        <span>Catégorie Active</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="closeCreateModal()" class="px-5 py-2.5 rounded-full text-gray-400 hover:text-white glass-panel font-semibold">
                    Annuler
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold shadow-lg shadow-gold-500/20">
                    Enregistrer la catégorie
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification de Catégorie -->
<div id="modal-edit-cat" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-[#12141c] border border-white/10 rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl relative">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="text-base font-bold text-white">
                Modifier la Catégorie
            </h3>
            <button type="button" onclick="closeEditModal()" class="text-gray-400 hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form id="edit-cat-form" method="POST" class="space-y-4 text-xs">
            <?= csrf_field() ?>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Nom de la Catégorie *</label>
                <input type="text" id="edit-cat-name" name="name" required 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Slug URL *</label>
                <input type="text" id="edit-cat-slug" name="slug" required 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Description</label>
                <textarea id="edit-cat-desc" name="description" rows="2" 
                          class="w-full bg-[#181b26] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Ordre d'affichage</label>
                    <input type="number" id="edit-cat-order" name="display_order" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-gray-300">
                        <input type="checkbox" id="edit-cat-active" name="is_active" value="1" class="w-4 h-4 rounded text-gold-500 focus:ring-0">
                        <span>Catégorie Active</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-full text-gray-400 hover:text-white glass-panel font-semibold">
                    Annuler
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold shadow-lg shadow-gold-500/20">
                    Mettre à jour
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('modal-create-cat').classList.remove('hidden');
    document.getElementById('modal-create-cat').classList.add('flex');
}
function closeCreateModal() {
    document.getElementById('modal-create-cat').classList.add('hidden');
    document.getElementById('modal-create-cat').classList.remove('flex');
}
function openEditModal(cat) {
    document.getElementById('edit-cat-form').action = '<?= url("admin/categories") ?>/' + cat.id + '/modifier';
    document.getElementById('edit-cat-name').value = cat.name || '';
    document.getElementById('edit-cat-slug').value = cat.slug || '';
    document.getElementById('edit-cat-desc').value = cat.description || '';
    document.getElementById('edit-cat-order').value = cat.display_order || 0;
    document.getElementById('edit-cat-active').checked = !!parseInt(cat.is_active);

    document.getElementById('modal-edit-cat').classList.remove('hidden');
    document.getElementById('modal-edit-cat').classList.add('flex');
}
function closeEditModal() {
    document.getElementById('modal-edit-cat').classList.add('hidden');
    document.getElementById('modal-edit-cat').classList.remove('flex');
}
</script>

<?php \App\Core\View::stop(); ?>
