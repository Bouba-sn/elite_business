/**
 * ELITE BUSINESS E-COMMERCE - ADMIN JAVASCRIPT ENGINE
 */

document.addEventListener('DOMContentLoaded', () => {

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const baseUrl = (document.querySelector('meta[name="base-url"]')?.getAttribute('content') || '').replace(/\/$/, '');
    const appUrl = (path) => baseUrl ? `${baseUrl}/${path.replace(/^\//, '')}` : `/${path.replace(/^\//, '')}`;

    // Admin login form
    const adminLoginForm = document.getElementById('admin-login-form');
    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('btn-admin-login');
            if (btn) btn.disabled = true;

            const url = adminLoginForm.getAttribute('action') || appUrl('admin/connexion');

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(adminLoginForm)
                });

                const data = await res.json();
                if (data.success && data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Échec de la connexion. Veuillez vérifier vos identifiants.');
                    if (btn) btn.disabled = false;
                }
            } catch (err) {
                // If fetch encounters an issue, submit normally as fallback
                adminLoginForm.submit();
            }
        });
    }

    // Admin order status update
    const statusForm = document.getElementById('admin-order-status-form');
    if (statusForm) {
        statusForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const oid = statusForm.dataset.orderId;

            const res = await fetch(appUrl(`admin/commandes/${oid}/statut`), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(statusForm)
            });

            const data = await res.json();
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Erreur lors de la mise à jour.');
            }
        });
    }

    // Admin product delete button
    document.querySelectorAll('.btn-delete-prod').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (!confirm('Êtes-vous sûr de vouloir supprimer définitivement ce produit ?')) return;
            const pid = btn.dataset.id;

            const res = await fetch(appUrl(`admin/produits/${pid}/supprimer`), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await res.json();
            if (data.success) {
                location.reload();
            } else {
                alert('Impossible de supprimer.');
            }
        });
    });

});
