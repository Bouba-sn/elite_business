<?php \App\Core\View::start('content'); ?>

<div class="space-y-8">

    <!-- En-tête -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Designs de Customisation &amp; Demandes Clients</h2>
            <p class="text-xs text-gray-400">Gérez les skins/modèles présentés sur le site et enregistrez vos customisations clients</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="<?= route('admin.custom.create') ?>"
               class="px-5 py-2.5 rounded-full bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition-all flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Enregistrer une Customisation</span>
            </a>
            <button type="button" onclick="openCreateDesignModal()" class="px-5 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold text-xs shadow-lg shadow-gold-500/20 transition-all flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Ajouter un Design</span>
            </button>
        </div>
    </div>

    <!-- SECTION 1 : MODÈLES DE DESIGNS EN BOUTIQUE -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <span>Modèles & Skins Exposés sur le Site</span>
                <span class="text-xs text-gold-400 font-normal">(<?= count($designs) ?> designs actifs)</span>
            </h3>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($designs as $d): ?>
                <?php 
                    $imgSrc = str_starts_with($d['image'], 'uploads/') || str_starts_with($d['image'], 'custom/')
                        ? asset('images/' . $d['image'])
                        : asset($d['image']);
                ?>
                <div class="glass-panel p-4 rounded-3xl border border-white/10 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="aspect-video w-full rounded-2xl overflow-hidden bg-black/40 relative">
                            <img src="<?= $imgSrc ?>" alt="<?= e($d['title']) ?>" class="w-full h-full object-cover">
                            <span class="absolute top-2 right-2 px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $d['is_active'] ? 'bg-emerald-500/90 text-white' : 'bg-gray-800 text-gray-300' ?>">
                                <?= $d['is_active'] ? 'En ligne' : 'Masqué' ?>
                            </span>
                        </div>
                        <div>
                            <h4 class="font-bold text-white text-sm"><?= e($d['title']) ?></h4>
                            <?php if (!empty($d['description'])): ?>
                                <p class="text-xs text-gray-400 mt-1"><?= e($d['description']) ?></p>
                            <?php endif; ?>
                            <div class="text-xs font-semibold text-gold-400 mt-2">
                                Tarif : <?= format_price($d['price']) ?>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-white/5 flex items-center justify-between text-xs">
                        <span class="text-gray-500 text-[11px]">Ordre: <?= $d['display_order'] ?></span>
                        <div class="space-x-3">
                            <button type="button" 
                                    onclick='openEditDesignModal(<?= json_encode($d, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'
                                    class="text-gold-400 hover:text-gold-300 font-semibold cursor-pointer hover:underline">
                                Modifier
                            </button>
                            <form action="<?= route('admin.custom.designs.destroy', ['id' => $d['id']]) ?>" method="POST" class="inline" onsubmit="return confirm('Supprimer ce design ?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold cursor-pointer hover:underline">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- SECTION 2 : DEMANDES CLIENTS SUR-MESURE -->
    <div id="requests" class="space-y-4 pt-6 border-t border-white/10">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <span>Demandes de Customisation Clients</span>
                <?php if ($pendingRequestsCount > 0): ?>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-bold text-xs border border-amber-500/30">
                        <?= $pendingRequestsCount ?> nouvelle<?= $pendingRequestsCount > 1 ? 's' : '' ?>
                    </span>
                <?php endif; ?>
            </h3>
        </div>

        <div class="glass-panel rounded-3xl overflow-hidden p-6 border border-white/10">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-400 border-b border-white/10 uppercase font-semibold text-[11px] tracking-wider">
                            <th class="pb-3.5">Client & Contact</th>
                            <th class="pb-3.5">PC / Machine</th>
                            <th class="pb-3.5">Budget</th>
                            <th class="pb-3.5">Photo envoyée</th>
                            <th class="pb-3.5">Statut</th>
                            <th class="pb-3.5 text-right">Action Rapide</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-500">Aucune demande de customisation client reçue pour le moment.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $r): ?>
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="py-4">
                                        <div class="font-bold text-white"><?= e($r['name']) ?></div>
                                        <div class="text-gray-400 text-[11px] mt-0.5"><?= e($r['phone']) ?></div>
                                        <?php if (!empty($r['email'])): ?>
                                            <div class="text-gray-500 text-[10px]"><?= e($r['email']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 text-gray-300">
                                        <div><strong><?= e($r['computer_type']) ?></strong></div>
                                        <div class="text-gray-500 text-[11px]"><?= e($r['usage_type']) ?></div>
                                        <?php if (!empty($r['storage'])): ?>
                                            <div class="text-gold-400/80 text-[10px]"><?= e($r['storage']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 font-semibold text-gold-400">
                                        <?= e($r['budget'] ?? '5 000 FCFA') ?>
                                    </td>
                                    <td class="py-4">
                                        <?php if (!empty($r['image_path'])): ?>
                                            <a href="<?= asset($r['image_path']) ?>" target="_blank" class="inline-block relative rounded-lg overflow-hidden border border-white/20 group">
                                                <img src="<?= asset($r['image_path']) ?>" class="w-12 h-12 object-cover">
                                                <span class="absolute inset-0 bg-black/40 flex items-center justify-center text-[10px] text-white opacity-0 group-hover:opacity-100 transition-opacity">Voir</span>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-gray-500 text-[11px]">Pas d'image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4">
                                        <form action="<?= route('admin.custom.requests.status', ['id' => $r['id']]) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <select name="status" onchange="this.form.submit()" class="bg-[#181b26] text-xs text-gray-200 border border-white/10 rounded-lg px-2 py-1 focus:outline-none focus:border-gold-400 cursor-pointer">
                                                <option value="new" <?= $r['status'] === 'new' ? 'selected' : '' ?>>Nouveau</option>
                                                <option value="contacted" <?= $r['status'] === 'contacted' ? 'selected' : '' ?>>Contacté</option>
                                                <option value="quoted" <?= $r['status'] === 'quoted' ? 'selected' : '' ?>>Devis envoyé</option>
                                                <option value="closed" <?= $r['status'] === 'closed' ? 'selected' : '' ?>>Terminé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="py-4 text-right">
                                        <?php 
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $r['phone']);
                                            if (str_starts_with($cleanPhone, '7') && strlen($cleanPhone) === 9) {
                                                $cleanPhone = '221' . $cleanPhone;
                                            }
                                        ?>
                                        <a href="https://wa.me/<?= $cleanPhone ?>?text=Bonjour%20<?= urlencode($r['name']) ?>,%20nous%20avons%20bien%20reçu%20votre%20demande%20de%20customisation%20PC%20sur%20Elite%20Business." 
                                           target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#25D366]/20 border border-[#25D366]/40 text-[#25D366] hover:bg-[#25D366] hover:text-white font-semibold text-[11px] transition-all">
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                            Contacter WhatsApp
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Modal Création de Design -->
<div id="modal-create-design" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-[#12141c] border border-white/10 rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl relative">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="text-base font-bold text-white">
                Ajouter un Modèle de Customisation
            </h3>
            <button type="button" onclick="closeCreateDesignModal()" class="text-gray-400 hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form action="<?= route('admin.custom.designs.store') ?>" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            <?= csrf_field() ?>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Titre du Design *</label>
                <input type="text" name="title" required placeholder="Ex: Cyber Samurai Neo-Tokyo, Marbre Noir & Or..." 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Image du Design * (Fichier photo)</label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full bg-[#181b26] text-gray-300 px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500 file:text-black">
                <p class="text-[11px] text-gray-500 mt-1">Format recommandé : JPG, PNG ou WebP au format paysage (aspect 16:9)</p>
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Description courte (Optionnelle)</label>
                <textarea name="description" rows="2" placeholder="Brève note sur les finitions, textures..." 
                          class="w-full bg-[#181b26] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Tarif indicatif (FCFA)</label>
                    <input type="number" name="price" value="5000" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Ordre d'affichage</label>
                    <input type="number" name="display_order" value="0" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center pt-2">
                <label class="inline-flex items-center gap-2 cursor-pointer text-gray-300">
                    <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4 rounded text-gold-500 focus:ring-0">
                    <span>Afficher en ligne immédiatement</span>
                </label>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="closeCreateDesignModal()" class="px-5 py-2.5 rounded-full text-gray-400 hover:text-white glass-panel font-semibold">
                    Annuler
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-gold-500 hover:bg-gold-400 text-black font-bold shadow-lg shadow-gold-500/20">
                    Publier le design
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Modification de Design -->
<div id="modal-edit-design" class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-[#12141c] border border-white/10 rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl relative">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="text-base font-bold text-white">
                Modifier le Modèle de Customisation
            </h3>
            <button type="button" onclick="closeEditDesignModal()" class="text-gray-400 hover:text-white text-xl font-bold cursor-pointer">&times;</button>
        </div>

        <form id="edit-design-form" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            <?= csrf_field() ?>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Titre du Design *</label>
                <input type="text" id="edit-design-title" name="title" required 
                       class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Changer l'image (Optionnel)</label>
                <input type="file" name="image" accept="image/*" 
                       class="w-full bg-[#181b26] text-gray-300 px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-gold-500 file:text-black">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-1">Description</label>
                <textarea id="edit-design-desc" name="description" rows="2" 
                          class="w-full bg-[#181b26] text-white px-4 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Tarif (FCFA)</label>
                    <input type="number" id="edit-design-price" name="price" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-300 font-semibold mb-1">Ordre d'affichage</label>
                    <input type="number" id="edit-design-order" name="display_order" 
                           class="w-full bg-[#181b26] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none">
                </div>
            </div>

            <div class="flex items-center pt-2">
                <label class="inline-flex items-center gap-2 cursor-pointer text-gray-300">
                    <input type="checkbox" id="edit-design-active" name="is_active" value="1" class="w-4 h-4 rounded text-gold-500 focus:ring-0">
                    <span>Actif en ligne</span>
                </label>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <button type="button" onclick="closeEditDesignModal()" class="px-5 py-2.5 rounded-full text-gray-400 hover:text-white glass-panel font-semibold">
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
function openCreateDesignModal() {
    document.getElementById('modal-create-design').classList.remove('hidden');
    document.getElementById('modal-create-design').classList.add('flex');
}
function closeCreateDesignModal() {
    document.getElementById('modal-create-design').classList.add('hidden');
    document.getElementById('modal-create-design').classList.remove('flex');
}
function openEditDesignModal(d) {
    document.getElementById('edit-design-form').action = '<?= url("admin/custom/designs") ?>/' + d.id + '/modifier';
    document.getElementById('edit-design-title').value = d.title || '';
    document.getElementById('edit-design-desc').value = d.description || '';
    document.getElementById('edit-design-price').value = d.price || 5000;
    document.getElementById('edit-design-order').value = d.display_order || 0;
    document.getElementById('edit-design-active').checked = !!parseInt(d.is_active);

    document.getElementById('modal-edit-design').classList.remove('hidden');
    document.getElementById('modal-edit-design').classList.add('flex');
}
function closeEditDesignModal() {
    document.getElementById('modal-edit-design').classList.add('hidden');
    document.getElementById('modal-edit-design').classList.remove('flex');
}
</script>

<?php \App\Core\View::stop(); ?>
