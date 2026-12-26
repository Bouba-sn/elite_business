<?php \App\Core\View::start('content'); ?>

<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="text-center mb-10 space-y-2">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Contactez l'Équipe Elite Business</h1>
        <p class="text-sm text-gray-400 max-w-md mx-auto">Une question technique, une demande de devis pro ou un suivi de commande ? Nous sommes à votre entière disposition.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
        
        <!-- Info column -->
        <div class="md:col-span-5 glass-panel p-6 sm:p-8 rounded-3xl space-y-6">
            <h3 class="font-bold text-white text-base border-b border-white/10 pb-3">Nos Coordonnées</h3>

            <div class="space-y-4 text-xs text-gray-300">
                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-gold-400/10 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div>
                        <strong class="text-white block">Boutique & Showroom</strong>
                        Keur Massar, Après Auchan cité Ucad 1, Dakar, Sénégal
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-gold-400/10 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <div>
                        <strong class="text-white block">Téléphone & WhatsApp</strong>
                        +221 77 473 14 93
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-gold-400/10 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <strong class="text-white block">Email</strong>
                        mbayeboubacar195@gmail.com
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-7 h-7 rounded-lg bg-gold-400/10 text-gold-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <strong class="text-white block">Horaires d'ouverture</strong>
                        Lundi au Samedi : 09h00 - 19h30
                    </div>
                </div>

                <div class="flex items-start gap-3 pt-1">
                    <div class="w-7 h-7 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm">
                        <img src="<?= asset('images/payments/wave-icon.png') ?>" alt="Wave" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <strong class="text-white block flex items-center gap-1.5">
                            <span>Paiement Wave</span>
                            <span class="text-[10px] px-1.5 py-0.2 rounded bg-blue-500/20 text-blue-400 font-bold border border-blue-500/30">0% frais</span>
                        </strong>
                        <span class="text-gray-300">Numéro Wave & Transfert : </span>
                        <a href="tel:+221774731493" class="text-gold-400 hover:underline font-mono font-bold">+221 77 473 14 93</a>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10 space-y-3">
                <a href="https://wa.me/221774731493" target="_blank" rel="noopener" class="w-full py-3 rounded-full bg-[#25D366] text-white font-bold text-xs flex items-center justify-center gap-2 shadow-lg shadow-[#25D366]/20 hover:scale-102 transition-all">
                    Écrire directement sur WhatsApp
                </a>

                <!-- Official Wave Payment Card -->
                <a href="<?= wave_payment_url() ?>" target="_blank" rel="noopener" class="p-3.5 rounded-2xl bg-[#0e1726] hover:bg-[#121f33] border border-blue-500/30 flex items-center justify-between gap-3 shadow-md transition-all hover:scale-102 group">
                    <div class="flex items-center gap-3">
                        <div class="h-9 px-2.5 bg-white rounded-xl flex items-center justify-center shrink-0 shadow-sm border border-gray-100">
                            <img src="<?= asset('images/payments/wave.png') ?>" alt="Wave Officiel" class="h-5 w-auto object-contain">
                        </div>
                        <div>
                            <span class="text-xs font-bold text-white group-hover:text-blue-300 transition-colors block">Paiement Wave Officiel</span>
                            <span class="text-[11px] text-gray-400">Règlement instantané sécurisé sans frais</span>
                        </div>
                    </div>
                    <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-blue-500 text-white shrink-0">Payer</span>
                </a>
            </div>
        </div>

        <!-- Form column -->
        <div class="md:col-span-7 glass-panel p-6 sm:p-8 rounded-3xl">
            <form id="contact-form" class="space-y-4">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Votre Nom *</label>
                        <input type="text" name="name" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-400 mb-1">Téléphone</label>
                        <input type="tel" name="phone" placeholder="+221..." class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Adresse Email *</label>
                    <input type="email" name="email" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Sujet du message *</label>
                    <input type="text" name="subject" required placeholder="Ex: Disponibilité PC portable Dell, Devis entreprise..." class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-400 mb-1">Message *</label>
                    <textarea name="message" rows="4" required class="w-full bg-[#12141c] text-white px-4 py-2.5 rounded-xl border border-white/10 focus:border-gold-400 focus:outline-none text-sm"></textarea>
                </div>

                <button type="submit" id="btn-submit-contact" class="w-full py-3.5 rounded-full bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-400 hover:to-gold-500 text-black font-bold text-sm tracking-wide shadow-lg shadow-gold-500/20 transition-all hover:scale-102">
                    Envoyer le message
                </button>
            </form>
        </div>

    </div>
</div>

<?php \App\Core\View::stop(); ?>
