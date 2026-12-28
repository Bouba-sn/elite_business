<?php \App\Core\View::start('content'); ?>

<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gold-400 font-semibold mb-1">
                <a href="<?= route('admin.dashboard') ?>" class="hover:underline">Dashboard</a> &gt; 
                <a href="<?= route('admin.products') ?>" class="hover:underline">Produits</a> &gt; 
                <span class="text-gray-400">Modifier le Produit</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">
                Modifier : <?= e($product['name']) ?>
            </h1>
            <p class="text-xs text-gray-400 mt-1">Mettez à jour les prix, la description, les caractéristiques ou le stock.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="<?= route('product.show', ['slug' => $product['slug']]) ?>" target="_blank" class="px-4 py-2 rounded-xl text-xs font-semibold text-gold-400 hover:text-white glass-panel transition-all">
                Voir sur le site ↗
            </a>
            <a href="<?= route('admin.products') ?>" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-300 hover:text-white glass-panel transition-all">
                &larr; Retour
            </a>
        </div>
    </div>

    <!-- Edit Product Form -->
    <form action="<?= route('admin.products.update', ['id' => $product['id']]) ?>" method="POST" enctype="multipart/form-data" class="space-y-6" id="edit-product-form">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Colonne Principale (2 colonnes) : Infos de base, description, prix -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Carte Informations Générales -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
                    <h2 class="text-base font-bold text-white border-b border-white/10 pb-3">
                        Informations Principales
                    </h2>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="name">
                            Nom du Produit <span class="text-rose-400">*</span>
                        </label>
                        <input type="text" name="name" id="name" required value="<?= e($product['name']) ?>" 
                               class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="category_id">
                                Catégorie <span class="text-rose-400">*</span>
                            </label>
                            <select name="category_id" id="category_id" required 
                                    class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none cursor-pointer">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $product['category_id'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="brand_id">
                                Marque
                            </label>
                            <select name="brand_id" id="brand_id" 
                                    class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none cursor-pointer">
                                <option value="">-- Aucune marque --</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>" <?= $brand['id'] == $product['brand_id'] ? 'selected' : '' ?>>
                                        <?= e($brand['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="short_description">
                            Description Courte (Résumé)
                        </label>
                        <input type="text" name="short_description" id="short_description" value="<?= e($product['short_description'] ?? '') ?>" 
                               class="w-full bg-[#12141c] text-white text-xs px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="description">
                            Description Complète & Spécifications Techniques
                        </label>
                        <textarea name="description" id="description" rows="5" 
                                  class="w-full bg-[#12141c] text-white text-xs p-4 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all"><?= e($product['description'] ?? '') ?></textarea>
                    </div>
                </div>

                <!-- Carte Tarification & Inventaire -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
                    <h2 class="text-base font-bold text-white border-b border-white/10 pb-3">
                        Tarification & Gestion des Stocks
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="price">
                                Prix Standard (FCFA) <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" step="1" min="0" name="price" id="price" required value="<?= (int) $product['price'] ?>" 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="sale_price">
                                Prix Promotionnel (FCFA, optionnel)
                            </label>
                            <input type="number" step="1" min="0" name="sale_price" id="sale_price" value="<?= !empty($product['sale_price']) ? (int) $product['sale_price'] : '' ?>" 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="stock">
                                Quantité en Stock Actuel <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" min="0" name="stock" id="stock" required value="<?= (int) $product['stock'] ?>" 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="sku">
                                Référence / Code SKU <span class="text-rose-400">*</span>
                            </label>
                            <input type="text" name="sku" id="sku" required value="<?= e($product['sku']) ?>" 
                                   class="w-full bg-[#12141c] text-white font-mono text-xs px-4 py-3 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                        </div>
                    </div>
                </div>

            </div>

            <!-- Colonne Latérale (1 colonne) : Image, Visibilité, Enregistrement -->
            <div class="space-y-6">
                
                <!-- Carte Photos du Produit (jusqu'à 2 photos) -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <h2 class="text-base font-bold text-white">Photos du Produit</h2>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-sky-500/15 text-sky-300 border border-sky-400/25">Jusqu'à 2</span>
                    </div>

                    <!-- Photo 1 (Principale) -->
                    <div class="space-y-2.5">
                        <label class="block text-xs font-semibold text-gray-300" for="product-image-file">
                            Photo 1 — Principale
                        </label>
                        <div class="w-full h-40 rounded-2xl bg-[#12141c] border border-white/10 flex flex-col items-center justify-center overflow-hidden relative group" id="preview-container">
                            <img id="image-preview" src="<?= asset('images/' . ($product['main_image'] ?? 'products/sneakers-3d.png')) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-contain p-2">
                        </div>
                        <input type="file" name="image" id="product-image-file" accept="image/*" 
                               class="w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-black hover:file:bg-gold-400 file:cursor-pointer cursor-pointer">
                    </div>

                    <!-- Photo 2 (Secondaire optionnelle) -->
                    <div class="space-y-2.5 pt-4 border-t border-white/10">
                        <label class="block text-xs font-semibold text-gray-300" for="product-image-file-2">
                            Photo 2 — Vue secondaire (Optionnelle)
                        </label>
                        <div class="w-full h-36 rounded-2xl bg-[#12141c] border border-dashed border-white/15 flex flex-col items-center justify-center overflow-hidden relative" id="preview-container-2">
                            <img id="image-preview-2"
                                 src="<?= !empty($secondImage) ? asset('images/' . $secondImage) : '' ?>"
                                 alt="<?= e($product['name']) ?> — Vue 2"
                                 class="<?= !empty($secondImage) ? '' : 'hidden' ?> w-full h-full object-contain p-2">
                            <span id="image-placeholder-2" class="<?= !empty($secondImage) ? 'hidden' : '' ?> text-[11px] text-slate-500 px-4 text-center">Aucune 2e photo enregistrée</span>
                        </div>
                        <input type="file" name="image_2" id="product-image-file-2" accept="image/*" 
                               class="w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-white/10 file:text-white hover:file:bg-sky-500/30 file:cursor-pointer cursor-pointer">
                        <?php if (!empty($secondImage)): ?>
                            <label class="flex items-center gap-2 text-[11px] text-rose-300 cursor-pointer pt-1">
                                <input type="checkbox" name="remove_image_2" value="1" class="w-3.5 h-3.5 rounded bg-gray-900 border-rose-400/40 text-rose-500">
                                <span>Supprimer la photo 2</span>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Carte Visibilité & Badges -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
                    <h2 class="text-base font-bold text-white border-b border-white/10 pb-3">
                        Mise en Avant
                    </h2>

                    <div class="space-y-3 text-xs">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?> class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">En Vedette</span>
                                <span class="text-[10px] text-gray-400">Mettre en avant sur la page d'accueil</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_popular" value="1" <?= !empty($product['is_popular']) ? 'checked' : '' ?> class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">Populaire</span>
                                <span class="text-[10px] text-gray-400">Afficher dans les produits tendance</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_promo" value="1" <?= !empty($product['is_promo']) ? 'checked' : '' ?> class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">Badge Promo</span>
                                <span class="text-[10px] text-gray-400">Activer l'étiquette promotionnelle</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Boutons d'Action -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-3">
                    <button type="submit" id="btn-update-product" 
                            class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-black text-sm shadow-xl shadow-gold-500/25 hover:scale-102 active:scale-98 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Mettre à jour le Produit</span>
                    </button>

                    <a href="<?= route('admin.products') ?>" 
                       class="w-full py-2.5 px-4 rounded-xl text-center text-xs font-semibold text-gray-400 hover:text-white block transition-colors">
                        Annuler
                    </a>
                </div>

            </div>

        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bindPreview = (inputId, imgId, placeholderId) => {
        const inp = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        const ph = placeholderId ? document.getElementById(placeholderId) : null;
        if (!inp || !img) return;
        inp.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    img.classList.remove('hidden');
                    ph?.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });
    };
    bindPreview('product-image-file', 'image-preview', null);
    bindPreview('product-image-file-2', 'image-preview-2', 'image-placeholder-2');
});
</script>

<?php \App\Core\View::stop(); ?>
