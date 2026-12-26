/**
 * ELITE BUSINESS E-COMMERCE - FRONTEND JAVASCRIPT ENGINE
 * Handles AJAX Cart, Live Search, Toast Notifications, Wishlist and Checkout
 */

document.addEventListener('DOMContentLoaded', () => {

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const baseUrl = (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '').replace(/\/$/, '');
    const appUrl = (path) => `${baseUrl}/${path.replace(/^\//, '')}`;

    // Toast Notification Utility
    window.showToast = function (message, type = 'success') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-6 left-6 z-50 flex flex-col gap-2 max-w-sm';
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        const bg = type === 'success' ? 'bg-emerald-950/90 border-emerald-500/40 text-emerald-200' : 'bg-rose-950/90 border-rose-500/40 text-rose-200';
        toast.className = `${bg} border backdrop-blur-xl px-4 py-3 rounded-2xl shadow-2xl text-xs font-semibold flex items-center justify-between gap-3 transform translate-y-4 opacity-0 transition-all duration-300`;
        toast.innerHTML = `<span>${message}</span><button class="text-white/60 hover:text-white">&times;</button>`;

        toast.querySelector('button').addEventListener('click', () => toast.remove());
        container.appendChild(toast);

        requestAnimationFrame(() => {
            toast.classList.remove('translate-y-4', 'opacity-0');
        });

        setTimeout(() => {
            toast.classList.add('opacity-0');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    };

    // Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Live Search Autocomplete
    const searchInput = document.getElementById('header-search-input');
    const searchDropdown = document.getElementById('search-results-dropdown');
    let debounceTimer = null;

    if (searchInput && searchDropdown) {
        searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const q = e.target.value.trim();

            if (q.length < 2) {
                searchDropdown.classList.add('hidden');
                searchDropdown.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    const searchApi = document.querySelector('meta[name="search-url"]')?.getAttribute('content') || appUrl('api/search');
                    const res = await fetch(`${searchApi}?q=${encodeURIComponent(q)}`);
                    const data = await res.json();

                    if (!data.products.length && !data.categories.length) {
                        searchDropdown.innerHTML = `<div class="text-xs text-gray-500 p-2 text-center">Aucun résultat trouvé pour "${q}"</div>`;
                        searchDropdown.classList.remove('hidden');
                        return;
                    }

                    let html = '';
                    if (data.categories.length) {
                        html += `<div class="text-[10px] uppercase font-bold text-gray-500 mb-1 px-2">Catégories</div>`;
                        data.categories.forEach(c => {
                            html += `<a href="${c.url}" class="block px-2 py-1.5 text-xs text-gold-400 hover:bg-white/5 rounded-lg">${c.name}</a>`;
                        });
                    }

                    if (data.products.length) {
                        html += `<div class="text-[10px] uppercase font-bold text-gray-500 mt-2 mb-1 px-2">Produits</div>`;
                        data.products.forEach(p => {
                            html += `
                                <a href="${p.url}" class="flex items-center gap-3 p-2 hover:bg-white/5 rounded-xl transition-colors">
                                    <img src="${p.image_url}" class="w-8 h-8 rounded-lg bg-black object-contain p-0.5">
                                    <div class="flex-1 min-w-0">
                                        <div class="text-xs font-semibold text-white truncate">${p.name}</div>
                                        <div class="text-[11px] font-bold text-gold-400">${p.price_formatted}</div>
                                    </div>
                                </a>
                            `;
                        });
                    }

                    searchDropdown.innerHTML = html;
                    searchDropdown.classList.remove('hidden');
                } catch (err) {
                    console.error(err);
                }
            }, 250);
        });

        // Hide when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                searchDropdown.classList.add('hidden');
            }
        });
    }

    // Quick Add To Cart from Card Buttons
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const pid = btn.dataset.productId;
            btn.disabled = true;

            try {
                const res = await fetch(appUrl('panier/ajouter'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid, quantity: 1 })
                });

                const data = await res.json();
                if (data.success) {
                    showToast(data.message);
                    const counter = document.getElementById('cart-counter');
                    if (counter) counter.textContent = data.cart_count;
                } else {
                    showToast(data.message || 'Erreur lors de l\'ajout.', 'error');
                }
            } catch (err) {
                showToast('Impossible de joindre le serveur.', 'error');
            } finally {
                btn.disabled = false;
            }
        });
    });

    // Add To Cart from Product Detail Page
    const detailAddBtn = document.getElementById('btn-add-detail');
    if (detailAddBtn) {
        detailAddBtn.addEventListener('click', async () => {
            const pid = detailAddBtn.dataset.productId;
            const qty = parseInt(document.getElementById('buy-qty')?.value || '1', 10);
            detailAddBtn.disabled = true;

            try {
                const res = await fetch(appUrl('panier/ajouter'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid, quantity: qty })
                });

                const data = await res.json();
                if (data.success) {
                    showToast(data.message);
                    const counter = document.getElementById('cart-counter');
                    if (counter) counter.textContent = data.cart_count;
                } else {
                    showToast(data.message || 'Erreur', 'error');
                }
            } catch (err) {
                showToast('Erreur serveur.', 'error');
            } finally {
                detailAddBtn.disabled = false;
            }
        });
    }

    // Wishlist Toggle
    document.querySelectorAll('.btn-wishlist-toggle').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const pid = btn.dataset.productId;

            try {
                const res = await fetch(appUrl('favoris/toggle'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: pid })
                });

                const data = await res.json();
                if (data.require_login) {
                    window.location.href = appUrl('connexion');
                    return;
                }

                if (data.success) {
                    showToast(data.message);
                    btn.classList.toggle('text-red-500', data.added);
                }
            } catch (err) {
                showToast('Erreur favoris', 'error');
            }
        });
    });

    // Cart Qty Buttons & Remove in Cart Page
    document.querySelectorAll('.btn-cart-qty').forEach(btn => {
        btn.addEventListener('click', async () => {
            const itemId = btn.dataset.itemId;
            const qty = btn.dataset.qty;

            const res = await fetch(appUrl('panier/mettre-a-jour'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ item_id: itemId, quantity: qty })
            });
            const data = await res.json();
            if (data.success) {
                location.reload();
            }
        });
    });

    document.querySelectorAll('.btn-cart-remove').forEach(btn => {
        btn.addEventListener('click', async () => {
            const itemId = btn.dataset.itemId;

            const res = await fetch(appUrl('panier/supprimer'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ item_id: itemId })
            });
            const data = await res.json();
            if (data.success) {
                location.reload();
            }
        });
    });

    // Apply Coupon
    const couponForm = document.getElementById('coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const code = document.getElementById('coupon-code-input').value.trim();

            const res = await fetch(appUrl('panier/coupon'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ code })
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message);
                setTimeout(() => location.reload(), 600);
            } else {
                showToast(data.message, 'error');
            }
        });
    }

    // Checkout Zone Fee Dynamic Calculation
    document.querySelectorAll('.shipping-zone-radio').forEach(radio => {
        radio.addEventListener('change', () => {
            const fee = parseFloat(radio.dataset.fee || '0');
            const subtotalEl = document.getElementById('co-subtotal');
            const discountEl = document.getElementById('co-discount');
            const feeEl = document.getElementById('co-shipping-fee');
            const totalEl = document.getElementById('co-total');

            if (subtotalEl && feeEl && totalEl) {
                const subtotal = parseFloat(subtotalEl.dataset.val || '0');
                const discount = parseFloat(discountEl?.dataset.val || '0');
                const newTotal = subtotal - discount + fee;

                feeEl.textContent = fee.toLocaleString('fr-FR') + ' FCFA';
                totalEl.textContent = newTotal.toLocaleString('fr-FR') + ' FCFA';
            }
        });
    });

    // Checkout Form Submission
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = document.getElementById('btn-submit-order');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Traitement en cours...';

            const formData = new FormData(checkoutForm);

            try {
                const res = await fetch(appUrl('commander/valider'), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await res.json();
                if (data.success && data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    showToast(data.message || 'Vérifiez les données du formulaire.', 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Confirmer et Commander';
                }
            } catch (err) {
                showToast('Erreur de validation de la commande.', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Confirmer et Commander';
            }
        });
    }

    // Generic Forms Handling (Login, Register, Contact, Custom PC)
    const handleAjaxForm = (formId, btnId, url) => {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById(btnId);
            if (btn) btn.disabled = true;

            const formData = new FormData(form);

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await res.json();
                if (data.success) {
                    showToast(data.message);
                    if (data.redirect) {
                        setTimeout(() => window.location.href = data.redirect, 600);
                    } else {
                        form.reset();
                    }
                } else {
                    showToast(data.message || 'Une erreur est survenue.', 'error');
                }
            } catch (err) {
                showToast('Erreur serveur.', 'error');
            } finally {
                if (btn) btn.disabled = false;
            }
        });
    };

    handleAjaxForm('login-form', 'btn-login', appUrl('connexion'));
    handleAjaxForm('register-form', 'btn-register', appUrl('inscription'));
    handleAjaxForm('contact-form', 'btn-submit-contact', appUrl('contact'));
    handleAjaxForm('custom-pc-form', 'btn-submit-custom', appUrl('customisation'));

});
