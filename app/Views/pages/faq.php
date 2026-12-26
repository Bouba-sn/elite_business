<?php \App\Core\View::start('content'); ?>

<div class="max-w-3xl mx-auto px-4 py-12 space-y-8">
    <div class="text-center space-y-2">
        <h1 class="text-3xl font-extrabold text-white">Foire Aux Questions (FAQ)</h1>
        <p class="text-xs text-gray-400">Tout ce que vous devez savoir pour commander en toute tranquillité</p>
    </div>

    <div class="space-y-4">
        <?php
        $faqs = [
            ["Comment commander sur Elite Business ?", "Vous pouvez commander directement en ligne en ajoutant vos articles au panier et en validant votre commande, ou commander en 1 clic par WhatsApp auprès de nos conseillers."],
            ["Quels sont les moyens de paiement acceptés ?", "Nous acceptons Wave Mobile Money (via notre lien officiel sans frais : https://pay.wave.com/m/M_sn_SJSi_uN37zrJ/c/sn/), le paiement en espèces à la livraison à Dakar, ainsi que Orange Money et cartes bancaires."],
            ["Quels sont les délais de livraison à Dakar et en région ?", "Les livraisons sur Dakar sont effectuées sous 24h ouvrées. Pour les régions de l'intérieur (Thiès, Saint-Louis, Kaolack, etc.), les expéditions sécurisées prennent entre 48h et 72h."],
            ["Le matériel est-il garanti ?", "Oui, tous nos ordinateurs, écrans et composants bénéficient d'une garantie constructeur et revendeur allant de 6 à 24 mois selon les gammes."],
            ["Comment fonctionne la customisation d'ordinateur ?", "Découvrez nos modèles de designs disponibles sur le site ou contactez-nous directement sur WhatsApp. Nous appliquons nos skins haute protection en atelier sous 24h."]
        ];
        ?>
        <?php foreach ($faqs as $f): ?>
            <div class="glass-panel p-6 rounded-2xl space-y-2">
                <h3 class="text-sm font-bold text-white"><?= e($f[0]) ?></h3>
                <p class="text-xs text-gray-400 leading-relaxed"><?= e($f[1]) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php \App\Core\View::stop(); ?>
