<?php \App\Core\View::start('content'); ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- En-tête simple -->
    <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
        <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight">
            Designs de Customisation
        </h1>
        <p class="text-gray-400 text-sm">
            Découvrez nos modèles et styles de customisation pour ordinateurs portables.
        </p>
    </div>

    <!-- Galerie de photos des designs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
        <?php foreach ($designs as $d): ?>
            <?php 
                $imgSrc = str_starts_with($d['image'], 'uploads/') || str_starts_with($d['image'], 'custom/')
                    ? asset('images/' . $d['image'])
                    : asset($d['image']);
            ?>
            <div class="group bg-[#11131e] border border-white/10 hover:border-gold-400/60 rounded-3xl overflow-hidden transition-all duration-300 hover:shadow-2xl hover:shadow-gold-500/10 flex flex-col">
                <div class="relative aspect-video overflow-hidden bg-black cursor-pointer" onclick="openPhotoModal('<?= $imgSrc ?>', '<?= e(addslashes($d['title'])) ?>')">
                    <img src="<?= $imgSrc ?>" 
                         alt="<?= e($d['title']) ?>" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition-colors"></div>
                </div>
                <div class="p-5 text-center">
                    <h3 class="text-base font-bold text-white group-hover:text-gold-400 transition-colors">
                        <?= e($d['title']) ?>
                    </h3>
                    <?php if (!empty($d['description'])): ?>
                        <p class="text-xs text-gray-400 mt-1"><?= e($d['description']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<!-- Modal zoom photo au clic -->
<div id="photo-modal" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-4" onclick="closePhotoModal()">
    <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closePhotoModal()" class="absolute -top-10 right-0 text-white/70 hover:text-white p-1 cursor-pointer transition-colors" title="Fermer">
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
</script>

<?php \App\Core\View::stop(); ?>
