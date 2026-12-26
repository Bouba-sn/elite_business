<?php \App\Core\View::start('content'); ?>

<style>
/* ==========================================================================
   STYLE DÉDIÉ ET ROBUSTE : CAISSE & ENREGISTREMENT DE VENTE
   Garantit un affichage 100% net, lisible, sans débordement
   ========================================================================== */
.pos-wrapper {
    width: 100%;
    max-width: 1400px;
    margin: 0 auto;
    box-sizing: border-box;
}

.pos-grid-layout {
    display: grid;
    grid-template-columns: 1fr 410px;
    gap: 24px;
    align-items: start;
}

@media (max-width: 1100px) {
    .pos-grid-layout {
        grid-template-columns: 1fr;
    }
}

/* Panneaux sombres & bordures dorées douces */
.pos-panel {
    background: #111420;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 18px;
    box-sizing: border-box;
}

/* Grille de produits fluide */
.pos-products-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 14px;
    max-height: calc(100vh - 240px);
    min-height: 520px;
    overflow-y: auto;
    padding-right: 6px;
}

/* Barre de défilement discrète et élégante */
.pos-products-container::-webkit-scrollbar,
.pos-cart-list::-webkit-scrollbar {
    width: 6px;
}
.pos-products-container::-webkit-scrollbar-track,
.pos-cart-list::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 4px;
}
.pos-products-container::-webkit-scrollbar-thumb,
.pos-cart-list::-webkit-scrollbar-thumb {
    background: rgba(212, 175, 55, 0.25);
    border-radius: 4px;
}
.pos-products-container::-webkit-scrollbar-thumb:hover,
.pos-cart-list::-webkit-scrollbar-thumb:hover {
    background: rgba(212, 175, 55, 0.5);
}

/* Carte Produit */
.pos-item-card {
    background: #161926;
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 14px;
    padding: 12px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    user-select: none;
}
.pos-item-card:hover {
    border-color: #D4AF37;
    background: #1c2032;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
}
.pos-item-card:active {
    transform: scale(0.98);
}
.pos-item-card.out-of-stock {
    opacity: 0.45;
    cursor: not-allowed;
    filter: grayscale(0.8);
}

/* Mode de paiement stylisé */
.pos-pay-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    border-radius: 14px;
    background: #161926;
    border: 2px solid rgba(255, 255, 255, 0.08);
    cursor: pointer;
    transition: all 0.2s ease;
    user-select: none;
}
.pos-pay-card:hover {
    background: #1b1f30;
    border-color: rgba(255, 255, 255, 0.2);
}
.pos-pay-card.active-wave {
    border-color: #1EA1F2;
    background: rgba(30, 161, 242, 0.08);
}
.pos-pay-card.active-om {
    border-color: #FF7900;
    background: rgba(255, 121, 0, 0.08);
}
.pos-pay-card.active-cash {
    border-color: #10B981;
    background: rgba(16, 185, 129, 0.08);
}

/* Logo container pour Orange Money et Wave */
.pos-logo-om-box {
    background: #FFFFFF;
    border-radius: 8px;
    padding: 3px 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 32px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}
.pos-logo-wave-box {
    background: #1EA1F2;
    border-radius: 8px;
    padding: 3px 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 32px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}
.pos-logo-cash-box {
    background: #10B981;
    border-radius: 8px;
    padding: 3px 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 32px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Radio indicator personnalisé */
.pos-radio-indicator {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    flex-shrink: 0;
}
.pos-pay-card.active-wave .pos-radio-indicator {
    border-color: #1EA1F2;
    background: #1EA1F2;
}
.pos-pay-card.active-om .pos-radio-indicator {
    border-color: #FF7900;
    background: #FF7900;
}
.pos-pay-card.active-cash .pos-radio-indicator {
    border-color: #10B981;
    background: #10B981;
}
.pos-radio-indicator::after {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #FFFFFF;
    display: none;
}
.pos-pay-card.active-wave .pos-radio-indicator::after,
.pos-pay-card.active-om .pos-radio-indicator::after,
.pos-pay-card.active-cash .pos-radio-indicator::after {
    display: block;
}

/* Panier scrollable */
.pos-cart-list {
    max-height: 220px;
    overflow-y: auto;
    padding-right: 4px;
}
</style>

<div class="pos-wrapper space-y-5">

    <!-- En-tête sobre et direct : Strict nécessaire -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-2 border-b border-white/10">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-white">
                Enregistrer une Vente
            </h1>
            <p class="text-xs text-gray-400 mt-0.5">Terminal de caisse direct : sélectionnez les produits, choisissez le mode de règlement et encaissez.</p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <a href="<?= route('admin.sales') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-gold-400 hover:text-white bg-gold-500/10 hover:bg-gold-500/20 border border-gold-400/30 transition-all">
                Historique des Ventes
            </a>
            <a href="<?= route('admin.dashboard') ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 border border-white/10 transition-all">
                <span>&larr;</span>
                <span>Tableau de bord</span>
            </a>
        </div>
    </div>

    <?php if (!empty($lastReceipt)): ?>
        <!-- BANNIÈRE REÇU VALIDÉ + ENVOI DIRECT WHATSAPP -->
        <div id="whatsapp-receipt-card" class="p-5 rounded-2xl bg-gradient-to-r from-emerald-950/80 via-[#0d1c2e] to-[#0a1424] border-2 border-[#25D366]/50 shadow-2xl shadow-[#25D366]/10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-[#25D366]/20 text-[#25D366] border border-[#25D366]/40">
                        Vente validée • Reçu prêt
                    </span>
                    <span class="text-xs font-mono font-bold text-white"><?= e($lastReceipt['order_number']) ?></span>
                </div>
                <p class="text-sm font-bold text-white">
                    Client : <span class="text-sky-300"><?= e($lastReceipt['customer_name']) ?></span>
                    (<span class="font-mono text-emerald-300"><?= e($lastReceipt['customer_phone']) ?></span>)
                    — <span class="font-mono text-sky-400"><?= e($lastReceipt['total_formatted']) ?></span>
                </p>
                <p class="text-[11px] text-slate-300">
                    Le reçu détaillé avec le message <em>« Merci pour votre confiance ! »</em> est prêt à être envoyé au client sur WhatsApp.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0 w-full md:w-auto">
                <a id="btn-send-wa-receipt"
                   href="<?= e($lastReceipt['whatsapp_url']) ?>"
                   target="_blank" rel="noopener noreferrer"
                   class="flex-1 md:flex-none px-5 py-3 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs shadow-lg shadow-[#25D366]/30 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    <span>Envoyer le reçu sur WhatsApp</span>
                </a>
                <a href="<?= route('admin.orders.show', ['id' => $lastReceipt['order_id']]) ?>"
                   target="_blank"
                   class="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-white font-bold text-xs transition-all">
                    Imprimer le reçu
                </a>
            </div>
        </div>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const waUrl = <?= json_encode($lastReceipt['whatsapp_url'], JSON_UNESCAPED_SLASHES) ?>;
                if (waUrl) {
                    window.open(waUrl, '_blank', 'noopener,noreferrer');
                }
            });
        </script>
    <?php endif; ?>

    <!-- Disposition 2 colonnes sans débordement -->
    <div class="pos-grid-layout">

        <!-- ===================================================================== -->
        <!-- COLONNE GAUCHE : CATALOGUE PRODUITS                                   -->
        <!-- ===================================================================== -->
        <div class="space-y-3 min-w-0">

            <!-- Recherche & Catégories -->
            <div class="pos-panel p-3.5 space-y-2.5">
                
                <!-- Champ de recherche rapide -->
                <div class="relative">
                    <input type="text" id="pos-product-search" 
                           placeholder="Rechercher un produit (nom, référence SKU)..." 
                           autocomplete="off"
                           class="w-full bg-[#181b28] text-white text-xs placeholder-gray-500 pl-9 pr-8 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-all">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <button type="button" id="pos-clear-search" class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white p-1" title="Effacer la recherche">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Filtres par catégorie -->
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1" id="pos-category-pills" style="scrollbar-width: thin;">
                    <button type="button" data-category="all" 
                            class="pos-cat-pill px-3 py-1.5 rounded-lg text-xs font-bold whitespace-nowrap transition-all bg-gold-500 text-black">
                        Tous (<?= count($products) ?>)
                    </button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" data-category="<?= e($cat['slug']) ?>" 
                                class="pos-cat-pill px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap transition-all bg-white/5 text-gray-300 hover:text-white hover:bg-white/10 border border-white/5">
                            <?= e($cat['name']) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Grille fluide des articles -->
            <div class="pos-products-container" id="pos-products-grid">
                <?php foreach ($products as $p): ?>
                    <?php 
                        $effectivePrice = (float) ($p['sale_price'] ?? $p['price']); 
                        $inStock = (int) $p['stock'] > 0;
                    ?>
                    <div class="pos-item-card <?= !$inStock ? 'out-of-stock' : '' ?>"
                         data-id="<?= $p['id'] ?>"
                         data-name="<?= e($p['name']) ?>"
                         data-sku="<?= e($p['sku']) ?>"
                         data-category="<?= e($p['category_slug'] ?? '') ?>"
                         data-price="<?= $effectivePrice ?>"
                         data-stock="<?= $p['stock'] ?>"
                         data-image="<?= asset('images/' . ($p['main_image'] ?? 'products/sneakers-3d.png')) ?>"
                         title="<?= !$inStock ? 'Rupture de stock' : 'Cliquer pour ajouter à la vente' ?>">
                        
                        <!-- Vignette Produit -->
                        <div class="w-full h-28 rounded-lg bg-black/40 p-2 flex items-center justify-center mb-2 overflow-hidden border border-white/5">
                            <img src="<?= asset('images/' . ($p['main_image'] ?? 'products/sneakers-3d.png')) ?>" 
                                 alt="<?= e($p['name']) ?>"
                                 class="max-h-full max-w-full object-contain pointer-events-none">
                        </div>

                        <!-- Nom & SKU -->
                        <div class="flex-1 min-w-0 mb-2">
                            <h4 class="text-xs font-bold text-white line-clamp-2 leading-snug" title="<?= e($p['name']) ?>">
                                <?= e($p['name']) ?>
                            </h4>
                            <span class="text-[10px] text-gray-500 font-mono block mt-0.5 truncate"><?= e($p['sku']) ?></span>
                        </div>

                        <!-- Prix & Stock -->
                        <div class="pt-2 border-t border-white/5 flex items-center justify-between gap-1">
                            <div>
                                <span class="text-xs font-extrabold text-gold-400 block font-mono">
                                    <?= format_price($effectivePrice) ?>
                                </span>
                            </div>
                            
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full whitespace-nowrap <?= $inStock ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'bg-rose-500/15 text-rose-400 border border-rose-500/20' ?>">
                                <?= $inStock ? $p['stock'] . ' en stock' : 'Épuisé' ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div id="pos-no-results" class="hidden text-center py-12 pos-panel text-gray-400 text-xs">
                Aucun produit ne correspond à votre recherche.
            </div>

        </div>

        <!-- ===================================================================== -->
        <!-- COLONNE DROITE : TICKET DE CAISSE & ENCAISSEMENT                      -->
        <!-- ===================================================================== -->
        <div class="space-y-3">
            <form action="<?= route('admin.sales.store') ?>" method="POST" id="pos-sale-form" 
                  class="pos-panel p-4 space-y-4">
                <?= csrf_field() ?>

                <!-- En-tête Panier -->
                <div class="flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-white text-sm">Ticket de Caisse</span>
                        <span id="pos-cart-badge" class="text-[11px] px-2 py-0.5 rounded-full bg-gold-500/20 text-gold-400 font-extrabold">0 article</span>
                    </div>

                    <button type="button" id="pos-clear-cart" class="text-xs text-rose-400 hover:text-rose-300 transition-colors">
                        Vider
                    </button>
                </div>

                <!-- Liste des articles sélectionnés -->
                <div class="pos-cart-list space-y-2" id="pos-cart-items">
                    <div id="pos-empty-msg" class="text-center py-8 text-gray-500 text-xs space-y-1">
                        <p class="font-medium text-gray-400">Le ticket est vide.</p>
                        <p class="text-[11px]">Cliquez sur un produit à gauche pour l'ajouter.</p>
                    </div>
                </div>

                <input type="hidden" name="items" id="pos-items-json" value="[]">

                <!-- MODES DE PAIEMENT OFFICIELS : WAVE, ORANGE MONEY, ESPÈCES -->
                <div class="space-y-2 pt-2 border-t border-white/10">
                    <label class="block text-xs font-bold text-gray-200">
                        Mode de règlement <span class="text-rose-400">*</span>
                    </label>

                    <div class="space-y-2">
                        
                        <!-- 1. Wave (Logo Officiel Wave) -->
                        <label class="pos-pay-card active-wave" data-method="wave">
                            <input type="radio" name="payment_method" value="wave" checked class="hidden">
                            <div class="pos-radio-indicator"></div>
                            
                            <div class="pos-logo-wave-box">
                                <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave" class="h-5 w-auto object-contain">
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-black text-white flex items-center gap-1.5">
                                    <span>Wave</span>
                                    <span class="text-[10px] font-normal text-blue-300">(Mobile Money)</span>
                                </div>
                                <span class="text-[10px] text-gray-400 block truncate">Paiement instantané sans frais</span>
                            </div>

                            <span class="w-4 h-4 rounded-full bg-[#1EA1F2]/20 text-[#1EA1F2] flex items-center justify-center check-indicator">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </label>

                        <!-- 2. Orange Money (Logo Officiel Orange Money sur fond blanc) -->
                        <label class="pos-pay-card" data-method="orange_money">
                            <input type="radio" name="payment_method" value="orange_money" class="hidden">
                            <div class="pos-radio-indicator"></div>
                            
                            <div class="pos-logo-om-box">
                                <img src="<?= asset('images/payments/orange-money.svg') ?>" alt="Orange Money" class="h-5 w-auto max-w-[90px] object-contain">
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-black text-white flex items-center gap-1.5">
                                    <span>Orange Money</span>
                                    <span class="text-[10px] font-normal text-orange-300">(#144#)</span>
                                </div>
                                <span class="text-[10px] text-gray-400 block truncate">Règlement mobile sécurisé</span>
                            </div>

                            <span class="w-4 h-4 rounded-full bg-[#FF7900]/20 text-[#FF7900] flex items-center justify-center opacity-0 check-indicator">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </label>

                        <!-- 3. Espèces (Cash direct) -->
                        <label class="pos-pay-card" data-method="cash">
                            <input type="radio" name="payment_method" value="cash" class="hidden">
                            <div class="pos-radio-indicator"></div>
                            
                            <div class="pos-logo-cash-box">
                                <img src="<?= asset('images/payments/cash.svg') ?>" alt="Espèces" class="h-5 w-auto object-contain">
                            </div>
                            
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-black text-white flex items-center gap-1.5">
                                    <span>Espèces</span>
                                    <span class="text-[10px] font-normal text-emerald-300">(Cash comptoir)</span>
                                </div>
                                <span class="text-[10px] text-gray-400 block truncate">Règlement direct en boutique</span>
                            </div>

                            <span class="w-4 h-4 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center opacity-0 check-indicator">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </label>

                    </div>
                </div>

                <!-- Informations Client & Téléphone WhatsApp Obligatoire -->
                <div class="pt-2 border-t border-white/10 space-y-2.5">
                    <div>
                        <label class="block text-xs font-bold text-white mb-1" for="customer_phone">
                            Téléphone WhatsApp du client <span class="text-rose-400">*</span>
                        </label>
                        <input type="tel" name="phone" id="customer_phone" required
                               placeholder="Ex: 77 473 14 93 (obligatoire pour le reçu)"
                               class="w-full bg-[#181b28] text-white text-xs px-3 py-2.5 rounded-xl border border-sky-400/40 focus:border-sky-400 focus:outline-none transition-colors font-mono">
                        <span id="phone-validation-hint" class="text-[10px] text-slate-400 mt-1 block">
                            Le reçu avec « Merci pour votre confiance » sera envoyé directement sur ce numéro WhatsApp.
                        </span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-300 mb-1" for="customer_name">
                            Nom du client <span class="text-gray-500 font-normal">(recommandé)</span>
                        </label>
                        <input type="text" name="customer_name" id="customer_name"
                               placeholder="Ex: Moussa Diop"
                               class="w-full bg-[#181b28] text-white text-xs px-3 py-2 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none transition-colors">
                    </div>
                </div>

                <!-- TOTAL & ENCAISSEMENT -->
                <div class="pt-2 border-t border-white/10 space-y-3">
                    <div class="p-3.5 rounded-xl bg-black/50 border border-gold-400/30 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-gray-400 block font-bold">Total à payer</span>
                            <span class="text-xs text-gray-300" id="pos-items-summary">0 article</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xl font-black text-gold-400 font-mono tracking-tight" id="pos-total-display">0 FCFA</span>
                        </div>
                    </div>

                    <button type="submit" id="pos-submit-btn" disabled
                            class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 disabled:opacity-35 disabled:cursor-not-allowed text-white font-black text-xs sm:text-sm transition-all shadow-lg shadow-sky-500/25 cursor-pointer flex items-center justify-center gap-2">
                        Valider la Vente &amp; Envoyer le Reçu WhatsApp
                    </button>
                </div>

            </form>
        </div>

    </div>

    <!-- ===================================================================== -->
    <!-- SECTION HISTORIQUE DES DERNIÈRES VENTES DE CAISSE                     -->
    <!-- ===================================================================== -->
    <?php if (!empty($recentSales)): ?>
        <div class="pos-panel p-4 space-y-3">
            <div class="flex items-center justify-between border-b border-white/10 pb-2.5">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-white">
                        Dernières Ventes Enregistrées en Caisse
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-gold-400/10 text-gold-400 border border-gold-400/20 font-bold">
                        <?= count($recentSales) ?> récentes
                    </span>
                </div>
                <a href="<?= route('admin.sales') ?>" class="text-xs text-gold-400 hover:text-gold-300 font-semibold hover:underline">
                    Voir tout l'historique des ventes &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-gray-400 uppercase text-[10px] tracking-wider border-b border-white/5">
                            <th class="pb-2">Heure</th>
                            <th class="pb-2">Réf. Vente</th>
                            <th class="pb-2">Client</th>
                            <th class="pb-2">Montant</th>
                            <th class="pb-2">Règlement</th>
                            <th class="pb-2 text-right">Reçu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        <?php foreach ($recentSales as $sale): ?>
                            <?php
                                $badge = match($sale['payment_method']) {
                                    'wave' => ['label' => 'Wave', 'class' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30'],
                                    'orange_money' => ['label' => 'Orange Money', 'class' => 'bg-orange-500/20 text-orange-400 border border-orange-500/30'],
                                    'cash' => ['label' => 'Espèces', 'class' => 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30'],
                                    default => ['label' => strtoupper($sale['payment_method']), 'class' => 'bg-gray-500/20 text-gray-300']
                                };
                            ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="py-2.5 text-gray-400 whitespace-nowrap"><?= date('H:i', strtotime($sale['created_at'])) ?></td>
                                <td class="py-2.5 font-mono font-bold text-white whitespace-nowrap"><?= e($sale['order_number']) ?></td>
                                <td class="py-2.5 text-gray-200"><?= e($sale['customer_firstname']) ?> <?= e($sale['customer_lastname']) ?></td>
                                <td class="py-2.5 font-black text-gold-400 font-mono"><?= format_price($sale['total']) ?></td>
                                <td class="py-2.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $badge['class'] ?>">
                                        <?= $badge['label'] ?>
                                    </span>
                                </td>
                                <td class="py-2.5 text-right">
                                    <a href="<?= route('admin.orders.show', ['id' => $sale['id']]) ?>" target="_blank" class="text-gray-300 hover:text-gold-400 text-xs font-semibold">
                                        Voir reçu
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- SCRIPT POS INTERACTIF -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    let cart = [];

    const searchInput = document.getElementById('pos-product-search');
    const clearSearchBtn = document.getElementById('pos-clear-search');
    const categoryPills = document.querySelectorAll('.pos-cat-pill');
    const productCards = document.querySelectorAll('.pos-item-card');
    const noResultsEl = document.getElementById('pos-no-results');

    const cartContainer = document.getElementById('pos-cart-items');
    const emptyMsg = document.getElementById('pos-empty-msg');
    const totalDisplay = document.getElementById('pos-total-display');
    const itemsSummary = document.getElementById('pos-items-summary');
    const cartBadge = document.getElementById('pos-cart-badge');
    const jsonInput = document.getElementById('pos-items-json');
    const submitBtn = document.getElementById('pos-submit-btn');
    const clearBtn = document.getElementById('pos-clear-cart');
    const phoneInput = document.getElementById('customer_phone');
    const phoneHint = document.getElementById('phone-validation-hint');

    function isPhoneValid() {
        const digits = (phoneInput?.value || '').replace(/\D/g, '');
        return digits.length >= 9;
    }

    function updateSubmitState() {
        const validPhone = isPhoneValid();
        submitBtn.disabled = !(cart.length > 0 && validPhone);
        if (phoneHint && phoneInput && phoneInput.value.trim() !== '') {
            if (validPhone) {
                phoneHint.textContent = 'Numéro WhatsApp valide — le reçu s\'ouvrira automatiquement après validation.';
                phoneHint.className = 'text-[10px] text-emerald-400 mt-1 block font-semibold';
            } else {
                phoneHint.textContent = 'Veuillez saisir un numéro valide (au moins 9 chiffres, ex: 77 473 14 93).';
                phoneHint.className = 'text-[10px] text-rose-400 mt-1 block font-semibold';
            }
        }
    }

    phoneInput?.addEventListener('input', updateSubmitState);

    let activeCategory = 'all';

    // 1. Filtrage produits par recherche & catégorie
    function filterProducts() {
        const query = searchInput.value.toLowerCase().trim();
        clearSearchBtn.classList.toggle('hidden', query.length === 0);

        let visible = 0;
        productCards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const sku = card.dataset.sku.toLowerCase();
            const cat = card.dataset.category.toLowerCase();

            const matchQuery = name.includes(query) || sku.includes(query);
            const matchCategory = (activeCategory === 'all') || (cat === activeCategory);

            const isShown = matchQuery && matchCategory;
            card.style.display = isShown ? 'flex' : 'none';
            if (isShown) visible++;
        });

        if (noResultsEl) noResultsEl.classList.toggle('hidden', visible > 0);
    }

    searchInput.addEventListener('input', filterProducts);
    clearSearchBtn.addEventListener('click', function () {
        searchInput.value = '';
        filterProducts();
        searchInput.focus();
    });

    categoryPills.forEach(pill => {
        pill.addEventListener('click', function () {
            categoryPills.forEach(p => {
                p.classList.remove('bg-gold-500', 'text-black');
                p.classList.add('bg-white/5', 'text-gray-300');
            });
            pill.classList.remove('bg-white/5', 'text-gray-300');
            pill.classList.add('bg-gold-500', 'text-black');

            activeCategory = pill.dataset.category;
            filterProducts();
        });
    });

    // 2. Clic sur un produit -> Ajout au panier
    productCards.forEach(card => {
        card.addEventListener('click', function () {
            const pid = parseInt(card.dataset.id, 10);
            const name = card.dataset.name;
            const price = parseFloat(card.dataset.price);
            const stock = parseInt(card.dataset.stock, 10);
            const image = card.dataset.image;

            if (stock <= 0) {
                alert('Produit en rupture de stock.');
                return;
            }

            const existing = cart.find(item => item.product_id === pid);
            if (existing) {
                if (existing.quantity < stock) {
                    existing.quantity++;
                } else {
                    alert('Stock disponible maximum atteint pour cet article (' + stock + ').');
                    return;
                }
            } else {
                cart.push({
                    product_id: pid,
                    name: name,
                    unit_price: price,
                    quantity: 1,
                    stock: stock,
                    image: image
                });
            }

            renderCart();
        });
    });

    // 3. Rendu du panier de vente
    function renderCart() {
        if (cart.length === 0) {
            cartContainer.innerHTML = '';
            cartContainer.appendChild(emptyMsg);
            totalDisplay.textContent = '0 FCFA';
            itemsSummary.textContent = '0 article';
            cartBadge.textContent = '0 article';
            jsonInput.value = '[]';
            submitBtn.disabled = true;
            return;
        }

        emptyMsg.remove();
        let total = 0;
        let totalQty = 0;
        let html = '';

        cart.forEach((item, index) => {
            const lineTotal = item.unit_price * item.quantity;
            total += lineTotal;
            totalQty += item.quantity;

            html += `
                <div class="flex items-center justify-between gap-2 p-2 rounded-xl bg-[#181b28] border border-white/5">
                    <img src="${item.image}" class="w-8 h-8 object-contain rounded-lg bg-black/40 p-1 shrink-0 pointer-events-none">
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-white truncate" title="${item.name}">${item.name}</div>
                        <div class="text-[11px] text-gold-400 font-semibold font-mono">${item.unit_price.toLocaleString('fr-FR')} FCFA</div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button type="button" class="btn-qty-minus w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 text-white flex items-center justify-center text-xs font-bold cursor-pointer" data-index="${index}">-</button>
                        <span class="w-5 text-center text-xs font-bold text-white">${item.quantity}</span>
                        <button type="button" class="btn-qty-plus w-6 h-6 rounded-lg bg-white/5 hover:bg-white/10 text-white flex items-center justify-center text-xs font-bold cursor-pointer" data-index="${index}">+</button>
                        <button type="button" class="btn-remove-item ml-1 text-gray-500 hover:text-rose-400 p-1 cursor-pointer transition-colors" data-index="${index}" title="Retirer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
            `;
        });

        cartContainer.innerHTML = html;
        totalDisplay.textContent = total.toLocaleString('fr-FR') + ' FCFA';
        itemsSummary.textContent = totalQty + (totalQty > 1 ? ' articles' : ' article');
        cartBadge.textContent = totalQty + (totalQty > 1 ? ' articles' : ' article');
        jsonInput.value = JSON.stringify(cart);
        updateSubmitState();

        // Écouteurs sur les boutons + et -
        cartContainer.querySelectorAll('.btn-qty-plus').forEach(b => {
            b.addEventListener('click', function (e) {
                e.stopPropagation();
                const idx = parseInt(b.dataset.index, 10);
                if (cart[idx].quantity < cart[idx].stock) {
                    cart[idx].quantity++;
                    renderCart();
                } else {
                    alert('Stock maximum disponible atteint.');
                }
            });
        });

        cartContainer.querySelectorAll('.btn-qty-minus').forEach(b => {
            b.addEventListener('click', function (e) {
                e.stopPropagation();
                const idx = parseInt(b.dataset.index, 10);
                if (cart[idx].quantity > 1) {
                    cart[idx].quantity--;
                } else {
                    cart.splice(idx, 1);
                }
                renderCart();
            });
        });

        cartContainer.querySelectorAll('.btn-remove-item').forEach(b => {
            b.addEventListener('click', function (e) {
                e.stopPropagation();
                const idx = parseInt(b.dataset.index, 10);
                cart.splice(idx, 1);
                renderCart();
            });
        });
    }

    // 4. Vider le panier
    clearBtn.addEventListener('click', function () {
        if (cart.length > 0 && confirm('Vider le ticket de vente en cours ?')) {
            cart = [];
            renderCart();
        }
    });

    // 5. Sélection des modes de paiement
    const payCards = document.querySelectorAll('.pos-pay-card');
    payCards.forEach(card => {
        card.addEventListener('click', function () {
            payCards.forEach(c => {
                c.classList.remove('active-wave', 'active-om', 'active-cash');
                const check = c.querySelector('.check-indicator');
                if (check) check.classList.add('opacity-0');
            });

            const method = card.dataset.method;
            const radio = card.querySelector('input');
            radio.checked = true;

            if (method === 'wave') {
                card.classList.add('active-wave');
            } else if (method === 'orange_money') {
                card.classList.add('active-om');
            } else if (method === 'cash') {
                card.classList.add('active-cash');
            }

            const check = card.querySelector('.check-indicator') || card.querySelector('span.text-xs:last-child');
            if (check) check.classList.remove('opacity-0');
        });
    });
});
</script>

<?php \App\Core\View::stop(); ?>
