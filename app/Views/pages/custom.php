<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-14">

    <!-- En-tête Atelier Customisation -->
    <div class="text-center max-w-2xl mx-auto space-y-3">
        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-sky-500/15 border border-sky-400/30 text-sky-300 text-[11px] font-bold uppercase tracking-widest">
            Atelier Élite Business Dakar
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight">
            Designs de <span class="text-sky-400">Customisation</span>
        </h1>
        <p class="text-slate-400 text-sm leading-relaxed">
            Découvrez nos modèles exclusifs de skins vinyle haute résistance pour PC portables et tours, ou envoyez-nous votre propre idée sur-mesure.
        </p>
    </div>

    <!-- Galerie de photos des designs actifs -->
    <?php if (empty($designs)): ?>
        <div class="glass-panel p-12 rounded-3xl text-center border border-white/10 space-y-3">
            <p class="text-slate-300 font-semibold text-sm">Nos prochains designs arrivent très bientôt !</p>
            <p class="text-xs text-slate-400">Vous pouvez déjà envoyer votre demande personnalisée via le formulaire ci-dessous ou sur WhatsApp.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <?php foreach ($designs as $d): ?>
                <?php
                    $rawImg = (string) ($d['image'] ?? '');
                    $imgSrc = str_starts_with($rawImg, 'uploads/')
                        ? url($rawImg)
                        : (str_starts_with($rawImg, 'custom/') ? asset('images/' . $rawImg) : asset($rawImg));
                    $waMsg = "Bonjour Élite Business, je souhaite commander le design de customisation « {$d['title']} » (" . format_price($d['price'] ?? 5000) . ").";
                ?>
                <article class="group glass-panel border border-sky-400/15 hover:border-sky-400/60 rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-[0_18px_42px_rgba(14,165,233,0.22)] flex flex-col">
                    <button type="button"
                            class="relative aspect-video overflow-hidden bg-[#070f28] cursor-pointer text-left w-full focus:outline-none focus:ring-2 focus:ring-sky-400"
                            data-modal-src="<?= e($imgSrc) ?>"
                            data-modal-title="<?= e($d['title']) ?>"
                            onclick="openPhotoModal(this.dataset.modalSrc, this.dataset.modalTitle)">
                        <img src="<?= $imgSrc ?>"
                             alt="<?= e($d['title']) ?>"
                             loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/15 group-hover:bg-transparent transition-colors"></div>
                        <?php if (!empty($d['price'])): ?>
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-[#04113d]/90 border border-sky-400/40 text-sky-300 text-xs font-extrabold backdrop-blur-md">
                                <?= format_price($d['price']) ?>
                            </span>
                        <?php endif; ?>
                    </button>

                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <h2 class="text-base font-extrabold text-white group-hover:text-sky-300 transition-colors">
                                <?= e($d['title']) ?>
                            </h2>
                            <?php if (!empty($d['description'])): ?>
                                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed"><?= e($d['description']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="flex items-center gap-2 pt-2 border-t border-white/10">
                            <a href="<?= whatsapp_url($waMsg) ?>" target="_blank" rel="noopener"
                               class="flex-1 py-2.5 px-4 rounded-full bg-[#25D366] hover:bg-[#20ba59] text-white font-bold text-xs text-center transition-all">
                                Commander sur WhatsApp
                            </a>
                            <a href="#demande-custom"
                               onclick="const n = document.getElementById('custom-notes'); if(n) n.value = 'Design souhaité : ' + <?= e(json_encode($d['title'])) ?>;"
                               class="py-2.5 px-3.5 rounded-full bg-sky-500/15 hover:bg-sky-500 text-sky-300 hover:text-white border border-sky-400/30 font-bold text-xs transition-all">
                                Devis
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Formulaire de demande de customisation sur-mesure -->
    <section id="demande-custom" class="glass-panel rounded-3xl p-6 sm:p-10 border border-sky-400/25 max-w-4xl mx-auto space-y-6">
        <div class="text-center space-y-1.5">
            <h2 class="text-2xl font-black text-white">Demander une Customisation Sur-Mesure</h2>
            <p class="text-xs text-slate-400">Envoyez votre modèle d'ordinateur et votre visuel : notre atelier vous répond rapidement sur WhatsApp.</p>
        </div>

        <div id="custom-form-alert" class="hidden px-4 py-3 rounded-xl text-xs font-semibold"></div>

        <form id="custom-request-form" action="<?= route('custom.post') ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= csrf_field() ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="custom-name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nom complet *</label>
                    <input id="custom-name" type="text" name="name" required placeholder="Votre nom"
                           class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
                </div>
                <div>
                    <label for="custom-phone" class="block text-xs font-semibold text-slate-300 mb-1.5">Téléphone WhatsApp *</label>
                    <input id="custom-phone" type="tel" name="phone" required placeholder="+221 77 ..."
                           class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-400/30 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="custom-type" class="block text-xs font-semibold text-slate-300 mb-1.5">Type d'appareil *</label>
                    <select id="custom-type" name="computer_type" required
                            class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none text-sm">
                        <option value="PC Portable">PC Portable (MacBook, HP, Dell, Lenovo...)</option>
                        <option value="PC Gaming">PC Portable Gaming</option>
                        <option value="Tour PC">Tour PC / Boîtier</option>
                        <option value="Autre">Autre appareil</option>
                    </select>
                </div>
                <div>
                    <label for="custom-usage" class="block text-xs font-semibold text-slate-300 mb-1.5">Zone à customiser *</label>
                    <select id="custom-usage" name="usage_type" required
                            class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none text-sm">
                        <option value="Dessus uniquement (5 000 FCFA)">Dessus uniquement (5 000 FCFA)</option>
                        <option value="Complet dessus + intérieur (10 000 FCFA)">Complet dessus + intérieur (10 000 FCFA)</option>
                        <option value="Création graphique sur-mesure">Création graphique sur-mesure</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="custom-dimensions" class="block text-xs font-semibold text-slate-300 mb-1.5">Modèle / Taille d'écran (optionnel)</label>
                    <input id="custom-dimensions" type="text" name="dimensions" placeholder="Ex: MacBook Pro 14 pouces, HP 15.6..."
                           class="w-full bg-[#0b1224] text-white px-4 py-2.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none text-sm">
                </div>
                <div>
                    <label for="custom-image" class="block text-xs font-semibold text-slate-300 mb-1.5">Votre image / inspiration (optionnel)</label>
                    <input id="custom-image" type="file" name="custom_image" accept="image/*"
                           class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-500 file:text-white hover:file:bg-sky-400 cursor-pointer">
                </div>
            </div>

            <div>
                <label for="custom-notes" class="block text-xs font-semibold text-slate-300 mb-1.5">Précisions / Design choisi</label>
                <textarea id="custom-notes" name="notes" rows="3" placeholder="Indiquez le nom du design ou vos envies (couleurs, thème, logo)..."
                          class="w-full bg-[#0b1224] text-white p-3.5 rounded-xl border border-white/15 focus:border-sky-400 focus:outline-none text-sm"></textarea>
            </div>

            <button type="submit" id="btn-submit-custom"
                    class="w-full py-3.5 rounded-full bg-gradient-to-r from-[#1e82ff] to-[#1356e8] hover:from-[#3391ff] hover:to-[#1e66f5] text-white font-extrabold text-sm shadow-lg shadow-sky-500/30 transition-all cursor-pointer">
                Envoyer ma demande de customisation
            </button>
        </form>
    </section>

</div>

<!-- Modal zoom photo au clic -->
<div id="photo-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-4" onclick="closePhotoModal()">
    <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closePhotoModal()" class="absolute -top-10 right-0 text-white/70 hover:text-white p-1 cursor-pointer transition-colors" title="Fermer" aria-label="Fermer l'aperçu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <img id="modal-img" src="" alt="Aperçu design" class="w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl border border-white/10">
        <div id="modal-title" class="text-white font-bold text-base mt-4 text-center"></div>
    </div>
</div>

<script>
function openPhotoModal(url, title) {
    const modal = document.getElementById('photo-modal');
    const img = document.getElementById('modal-img');
    const titleEl = document.getElementById('modal-title');
    img.src = url;
    titleEl.textContent = title;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePhotoModal() {
    const modal = document.getElementById('photo-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePhotoModal();
});

document.getElementById('custom-request-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.currentTarget;
    const btn = document.getElementById('btn-submit-custom');
    const alertBox = document.getElementById('custom-form-alert');
    btn.disabled = true;
    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form)
        });
        const data = await res.json();
        alertBox.className = data.success
            ? 'px-4 py-3 rounded-xl text-xs font-semibold bg-emerald-500/10 border border-emerald-500/35 text-emerald-300'
            : 'px-4 py-3 rounded-xl text-xs font-semibold bg-rose-500/10 border border-rose-500/35 text-rose-300';
        alertBox.textContent = data.message || (data.success ? 'Demande envoyée !' : 'Erreur de validation.');
        if (data.success) form.reset();
    } catch {
        alertBox.className = 'px-4 py-3 rounded-xl text-xs font-semibold bg-rose-500/10 border border-rose-500/35 text-rose-300';
        alertBox.textContent = 'Impossible de contacter le serveur.';
    } finally {
        btn.disabled = false;
    }
});
</script>

<?php \App\Core\View::stop(); ?>
