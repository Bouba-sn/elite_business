<?php

declare(strict_types=1);

use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\CategoryController;
use App\Controllers\Admin\CustomController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\DebtController;
use App\Controllers\Admin\OrderController;
use App\Controllers\Admin\ProductController;
use App\Core\Router;

/** @var Router $router */

$router->get('/admin/connexion', [AuthController::class, 'showLogin'], 'admin.login');
$router->post('/admin/connexion', [AuthController::class, 'login'], 'admin.login.post');
$router->post('/admin/deconnexion', [AuthController::class, 'logout'], 'admin.logout');

$router->group(['prefix' => 'admin', 'middleware' => 'admin'], function (Router $r) {
    $r->get('/', [DashboardController::class, 'index'], 'admin.dashboard');
    $r->get('/dashboard', [DashboardController::class, 'index']);

    // Produits & Customisation (RBAC: products.manage)
    $r->group(['middleware' => 'permission:products.manage'], function (Router $r) {
        $r->get('/produits', [ProductController::class, 'index'], 'admin.products');
        $r->get('/produits/nouveau', [ProductController::class, 'create'], 'admin.products.create');
        $r->post('/produits/creer', [ProductController::class, 'store'], 'admin.products.store');
        $r->get('/produits/{id}/modifier', [ProductController::class, 'edit'], 'admin.products.edit');
        $r->post('/produits/{id}/modifier', [ProductController::class, 'update'], 'admin.products.update');
        $r->post('/produits/{id}/supprimer', [ProductController::class, 'destroy'], 'admin.products.destroy');

        $r->get('/custom', [CustomController::class, 'index'], 'admin.custom');
        $r->get('/custom/enregistrer', [CustomController::class, 'createRecord'], 'admin.custom.create');
        $r->post('/custom/enregistrer', [CustomController::class, 'storeRecord'], 'admin.custom.store');
        $r->post('/custom/designs/creer', [CustomController::class, 'storeDesign'], 'admin.custom.designs.store');
        $r->post('/custom/designs/{id}/modifier', [CustomController::class, 'updateDesign'], 'admin.custom.designs.update');
        $r->post('/custom/designs/{id}/supprimer', [CustomController::class, 'destroyDesign'], 'admin.custom.designs.destroy');
        $r->post('/custom/requests/{id}/statut', [CustomController::class, 'updateRequestStatus'], 'admin.custom.requests.status');
    });

    // Catégories (RBAC: categories.manage)
    $r->group(['middleware' => 'permission:categories.manage'], function (Router $r) {
        $r->get('/categories', [CategoryController::class, 'index'], 'admin.categories');
        $r->post('/categories/creer', [CategoryController::class, 'store'], 'admin.categories.store');
        $r->post('/categories/{id}/modifier', [CategoryController::class, 'update'], 'admin.categories.update');
        $r->post('/categories/{id}/supprimer', [CategoryController::class, 'destroy'], 'admin.categories.destroy');
    });

    // Commandes & Ventes Caisse (RBAC: orders.manage)
    $r->group(['middleware' => 'permission:orders.manage'], function (Router $r) {
        $r->get('/commandes', [OrderController::class, 'index'], 'admin.orders');
        $r->get('/commandes/{id}', [OrderController::class, 'show'], 'admin.orders.show');
        $r->post('/commandes/{id}/statut', [OrderController::class, 'updateStatus'], 'admin.orders.status');

        $r->get('/ventes', [OrderController::class, 'salesIndex'], 'admin.sales');
        $r->get('/ventes/nouvelle', [OrderController::class, 'createSale'], 'admin.sales.create');
        $r->post('/ventes/enregistrer', [OrderController::class, 'storeSale'], 'admin.sales.store');
    });

    // Gestion des Créances & Dettes Clients (RBAC: debts.manage)
    $r->group(['middleware' => 'permission:debts.manage'], function (Router $r) {
        $r->get('/creances', [DebtController::class, 'index'], 'admin.debts');
        $r->get('/creances/nouvelle', [DebtController::class, 'create'], 'admin.debts.create');
        $r->post('/creances/creer', [DebtController::class, 'store'], 'admin.debts.store');
        $r->get('/creances/{id}', [DebtController::class, 'show'], 'admin.debts.show');
        $r->post('/creances/{id}/versement', [DebtController::class, 'addPayment'], 'admin.debts.payment');
        $r->post('/creances/{id}/supprimer', [DebtController::class, 'destroy'], 'admin.debts.destroy');
    });
});
