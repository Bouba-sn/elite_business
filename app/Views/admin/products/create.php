<?php \App\Core\View::start('content'); ?>

<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gold-400 font-semibold mb-1">
                <a href="<?= route('admin.dashboard') ?>" class="hover:underline">Dashboard</a> &gt; 
                <a href="<?= route('admin.products') ?>" class="hover:underline">Produits</a> &gt; 
                <span class="text-gray-400">Nouveau Produit</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-white">
                Ajouter un Nouveau Produit
            </h1>
            <p class="text-xs text-gray-400 mt-1">Créez une nouvelle fiche produit dans votre catalogue avec prix, stock et caractéristiques.</p>
        </div>

        <a href="<?= route('admin.products') ?>" class="px-4 py-2 rounded-xl text-xs font-semibold text-gray-300 hover:text-white glass-panel transition-all self-start sm:self-auto">
            &larr; Retour à la liste
        </a>
    </div>

    <!-- Create Product Form -->
    <form action="<?= route('admin.products.store') ?>" method="POST" enctype="multipart/form-data" class="space-y-6" id="create-product-form">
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
                        <input type="text" name="name" id="name" required value="<?= e((string) old('name')) ?>" placeholder="Ex: ASUS ROG Strix G16 (2024) - Intel i7, RTX 4070" 
                               class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('name') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none transition-all">
                        <?php if ($err = error('name')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="category_id">
                                Catégorie <span class="text-rose-400">*</span>
                            </label>
                            <select name="category_id" id="category_id" required 
                                    class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('category_id') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none cursor-pointer">
                                <option value="">-- Sélectionner une catégorie --</option>
                                <?php $oldCat = (string) old('category_id'); foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $oldCat === (string) $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($err = error('category_id')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="brand_id">
                                Marque (Optionnel)
                            </label>
                            <select name="brand_id" id="brand_id" 
                                    class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('brand_id') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none cursor-pointer">
                                <option value="">-- Aucune marque --</option>
                                <?php $oldBrand = (string) old('brand_id'); foreach ($brands as $brand): ?>
                                    <option value="<?= $brand['id'] ?>" <?= $oldBrand === (string) $brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($err = error('brand_id')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="short_description">
                            Description Courte (Résumé)
                        </label>
                        <input type="text" name="short_description" id="short_description" value="<?= e((string) old('short_description')) ?>" placeholder="Ex: Écran 16'' 240Hz, Core i7-13650HX, 16 Go DDR5, 1 To NVMe SSD" 
                               class="w-full bg-[#12141c] text-white text-xs px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="description">
                            Description Complète & Spécifications Techniques
                        </label>
                        <textarea name="description" id="description" rows="5" placeholder="Détaillez le produit, ses caractéristiques (processeur, RAM, stockage, connectique, garantie)..." 
                                  class="w-full bg-[#12141c] text-white text-xs p-4 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all"><?= e((string) old('description')) ?></textarea>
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
                            <input type="number" step="1" min="0" name="price" id="price" required value="<?= e((string) old('price')) ?>" placeholder="Ex: 850000" 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('price') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none transition-all">
                            <?php if ($err = error('price')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="sale_price">
                                Prix Promotionnel (FCFA, optionnel)
                            </label>
                            <input type="number" step="1" min="0" name="sale_price" id="sale_price" value="<?= e((string) old('sale_price')) ?>" placeholder="Ex: 799000" 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('sale_price') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none transition-all">
                            <?php if ($err = error('sale_price')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                            <span class="text-[10px] text-gray-500 mt-1 block">Laissez vide si le produit n'est pas en promotion.</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="stock">
                                Quantité en Stock Initial <span class="text-rose-400">*</span>
                            </label>
                            <input type="number" min="0" name="stock" id="stock" value="<?= e((string) old('stock', '5')) ?>" required 
                                   class="w-full bg-[#12141c] text-white text-sm px-4 py-3 rounded-xl border <?= error('stock') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none transition-all">
                            <?php if ($err = error('stock')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1.5" for="sku">
                                Référence / Code SKU <span class="text-gray-500 font-normal">(auto si vide)</span>
                            </label>
                            <div class="flex gap-2">
                                <input type="text" name="sku" id="sku" value="<?= e((string) old('sku')) ?>" placeholder="Ex: LAP-ROG-G16" 
                                       class="flex-1 bg-[#12141c] text-white font-mono text-xs px-4 py-3 rounded-xl border <?= error('sku') ? 'border-rose-500' : 'border-white/10' ?> focus:border-gold-400 focus:outline-none transition-all">
                                <button type="button" id="btn-gen-sku" class="px-3 py-2 bg-white/5 hover:bg-white/10 text-gold-400 text-xs font-semibold rounded-xl border border-white/10 hover:border-gold-400/40 transition-all shrink-0">
                                    Générer
                                </button>
                            </div>
                            <?php if ($err = error('sku')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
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
                            Photo 1 — Principale (JPG, PNG, WebP, AVIF)
                        </label>
                        <div class="w-full h-40 rounded-2xl bg-[#12141c] border border-dashed <?= error('image') ? 'border-rose-500' : 'border-white/20' ?> flex flex-col items-center justify-center overflow-hidden relative group" id="preview-container">
                            <img id="image-preview" src="<?= asset('images/products/sneakers-3d.png') ?>" alt="Prévisualisation Photo 1" class="w-full h-full object-contain p-2">
                        </div>
                        <input type="file" name="image" id="product-image-file" accept="image/jpeg,image/png,image/webp,image/gif,image/avif,image/*" 
                               class="w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-gold-500 file:text-black hover:file:bg-gold-400 file:cursor-pointer cursor-pointer">
                        <span id="image-status-1" class="text-[10px] text-gray-500 block">Affichée en premier sur les cartes et la fiche produit (compression auto si volumineuse).</span>
                        <?php if ($err = error('image')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                    </div>

                    <!-- Photo 2 (Secondaire optionnelle) -->
                    <div class="space-y-2.5 pt-4 border-t border-white/10">
                        <label class="block text-xs font-semibold text-gray-300" for="product-image-file-2">
                            Photo 2 — Vue secondaire (Optionnelle)
                        </label>
                        <div class="w-full h-36 rounded-2xl bg-[#12141c] border border-dashed <?= error('image_2') ? 'border-rose-500' : 'border-white/15' ?> flex flex-col items-center justify-center overflow-hidden relative" id="preview-container-2">
                            <img id="image-preview-2" src="" alt="Prévisualisation Photo 2" class="hidden w-full h-full object-contain p-2">
                            <span id="image-placeholder-2" class="text-[11px] text-slate-500 px-4 text-center">Aucune 2e photo sélectionnée</span>
                        </div>
                        <input type="file" name="image_2" id="product-image-file-2" accept="image/jpeg,image/png,image/webp,image/gif,image/avif,image/*" 
                               class="w-full text-xs text-gray-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-white/10 file:text-white hover:file:bg-sky-500/30 file:cursor-pointer cursor-pointer">
                        <span id="image-status-2" class="text-[10px] text-gray-500 block">Angle différent, détail ou vue portée (compression auto si volumineuse).</span>
                        <?php if ($err = error('image_2')): ?><p class="text-[11px] text-rose-400 mt-1"><?= e($err) ?></p><?php endif; ?>
                    </div>
                </div>

                <!-- Carte Visibilité & Badges -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-4">
                    <h2 class="text-base font-bold text-white border-b border-white/10 pb-3">
                        Mise en Avant
                    </h2>

                    <div class="space-y-3 text-xs">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">En Vedette</span>
                                <span class="text-[10px] text-gray-400">Mettre en avant sur la page d'accueil</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_popular" value="1" checked class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">Populaire</span>
                                <span class="text-[10px] text-gray-400">Afficher dans les produits tendance</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white/5 border border-white/5 hover:border-white/15 cursor-pointer transition-all">
                            <input type="checkbox" name="is_promo" value="1" class="w-4 h-4 rounded text-gold-500 focus:ring-gold-400 bg-gray-900 border-white/20">
                            <div>
                                <span class="font-bold text-white block">Badge Promo</span>
                                <span class="text-[10px] text-gray-400">Activer l'étiquette promotionnelle</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Boutons d'Action -->
                <div class="glass-panel p-6 rounded-3xl border border-white/10 space-y-3">
                    <button type="submit" id="btn-submit-product" 
                            class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-black text-sm shadow-xl shadow-gold-500/25 hover:scale-102 active:scale-98 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <span>Enregistrer le Produit</span>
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
    // 1. Auto-génération SKU
    const btnGenSku = document.getElementById('btn-gen-sku');
    const skuInput = document.getElementById('sku');
    const nameInput = document.getElementById('name');

    if (btnGenSku && skuInput) {
        btnGenSku.addEventListener('click', function () {
            const name = nameInput.value.trim();
            let prefix = 'EB-PROD';
            if (name.length > 2) {
                prefix = name.substring(0, 3).toUpperCase().replace(/[^A-Z0-9]/g, 'EB');
            }
            const randomCode = Math.floor(1000 + Math.random() * 9000);
            skuInput.value = `${prefix}-${randomCode}`;
        });
    }

    // 2. Prévisualisation & optimisation auto des 2 images (évite les rejets de taille serveur sur mobile)
    const SAFE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    const MAX_RAW_BYTES = 1500 * 1024; // 1.5 Mo -> compresse auto pour rester sous les limites hébergeur (2 Mo)
    const MAX_DIM = 1600;

    const optimizeImageIfNeeded = (file, statusEl) => new Promise((resolve) => {
        const needsResize = file.size > MAX_RAW_BYTES;
        const needsConvert = file.type && !SAFE_TYPES.includes(file.type.toLowerCase());
        if (!needsResize && !needsConvert) {
            if (statusEl) {
                statusEl.textContent = `Photo prête (${Math.max(1, Math.round(file.size / 1024))} Ko).`;
                statusEl.className = 'text-[10px] text-emerald-400 block';
            }
            resolve(file);
            return;
        }

        const reader = new FileReader();
        reader.onerror = () => resolve(file);
        reader.onload = (ev) => {
            const img = new Image();
            img.onerror = () => resolve(file);
            img.onload = () => {
                let w = img.naturalWidth || img.width;
                let h = img.naturalHeight || img.height;
                if (w > MAX_DIM || h > MAX_DIM) {
                    const ratio = Math.min(MAX_DIM / w, MAX_DIM / h);
                    w = Math.max(1, Math.round(w * ratio));
                    h = Math.max(1, Math.round(h * ratio));
                }
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                if (!ctx) { resolve(file); return; }
                ctx.drawImage(img, 0, 0, w, h);

                const isPng = (file.type || '').toLowerCase() === 'image/png';
                const targetMime = isPng ? 'image/webp' : 'image/jpeg';
                const targetExt = isPng ? 'webp' : 'jpg';
                canvas.toBlob((blob) => {
                    if (!blob) { resolve(file); return; }
                    const baseName = (file.name || 'photo').replace(/\.[^.]+$/, '');
                    const optimized = new File([blob], `${baseName}.${targetExt}`, { type: blob.type || targetMime });
                    if (statusEl) {
                        statusEl.textContent = `Optimisée automatiquement : ${Math.max(1, Math.round(optimized.size / 1024))} Ko (prête à enregistrer).`;
                        statusEl.className = 'text-[10px] text-emerald-400 block';
                    }
                    resolve(optimized);
                }, targetMime, 0.85);
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    const bindPreview = (inputId, imgId, placeholderId, statusId) => {
        const inp = document.getElementById(inputId);
        const img = document.getElementById(imgId);
        const ph = placeholderId ? document.getElementById(placeholderId) : null;
        const statusEl = statusId ? document.getElementById(statusId) : null;
        if (!inp || !img) return;
        inp.addEventListener('change', async function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                img.classList.remove('hidden');
                ph?.classList.add('hidden');
            };
            reader.readAsDataURL(file);

            const processed = await optimizeImageIfNeeded(file, statusEl);
            if (processed !== file && typeof DataTransfer !== 'undefined') {
                const dt = new DataTransfer();
                dt.items.add(processed);
                inp.files = dt.files;
            }
        });
    };
    bindPreview('product-image-file', 'image-preview', null, 'image-status-1');
    bindPreview('product-image-file-2', 'image-preview-2', 'image-placeholder-2', 'image-status-2');
});
</script>

<?php \App\Core\View::stop(); ?>
