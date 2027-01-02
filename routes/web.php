<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\HomeController;
use App\Controllers\PageController;
use App\Controllers\ShopController;
use App\Controllers\WishlistController;
use App\Core\Router;

/** @var Router $router */

// Vitrine & Boutique
$router->get('/', [HomeController::class, 'index'], 'home');
$router->get('/categories', [ShopController::class, 'index'], 'categories');
$router->get('/boutique', [ShopController::class, 'index'], 'shop');
$router->get('/categorie/{slug}', [ShopController::class, 'category'], 'category.show');
$router->get('/produit/{slug}', [ShopController::class, 'show'], 'product.show');
$router->get('/api/search', [ShopController::class, 'liveSearch'], 'api.search');

// Panier & Tunnel d'achat
$router->get('/panier', [CartController::class, 'index'], 'cart');
$router->post('/panier/ajouter', [CartController::class, 'add'], 'cart.add');
$router->post('/panier/mettre-a-jour', [CartController::class, 'update'], 'cart.update');
$router->post('/panier/supprimer', [CartController::class, 'remove'], 'cart.remove');
$router->post('/panier/coupon', [CartController::class, 'applyCoupon'], 'cart.coupon');

$router->get('/commander', [CheckoutController::class, 'index'], 'checkout');
$router->post('/commander/valider', [CheckoutController::class, 'process'], 'checkout.process');
$router->get('/commande/succes', [CheckoutController::class, 'confirmation'], 'checkout.success');

// Authentification Client & Réinitialisation Mot de Passe
$router->group(['middleware' => 'guest'], function (Router $r) {
    $r->get('/connexion', [AuthController::class, 'showLogin'], 'login');
    $r->post('/connexion', [AuthController::class, 'login'], 'login.post');
    $r->get('/inscription', [AuthController::class, 'showRegister'], 'register');
    $r->post('/inscription', [AuthController::class, 'register'], 'register.post');
});
$router->get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPassword'], 'password.request');
$router->post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLink'], 'password.email');
$router->get('/reinitialiser-mot-de-passe/{token}', [AuthController::class, 'showResetPassword'], 'password.reset');
$router->post('/reinitialiser-mot-de-passe', [AuthController::class, 'resetPassword'], 'password.update');
$router->post('/deconnexion', [AuthController::class, 'logout'], 'logout');

// Espace Client Sécurisé
$router->group(['middleware' => 'auth'], function (Router $r) {
    $r->get('/compte', [AccountController::class, 'index'], 'account');
    $r->get('/compte/commandes', [AccountController::class, 'orders'], 'account.orders');
    $r->get('/compte/commandes/{orderNumber}', [AccountController::class, 'orderDetail'], 'account.order_detail');
    $r->get('/compte/profil', [AccountController::class, 'profile'], 'account.profile');
    $r->post('/compte/profil', [AccountController::class, 'updateProfile'], 'account.profile.update');
    $r->get('/favoris', [WishlistController::class, 'index'], 'wishlist');
});
$router->post('/favoris/toggle', [WishlistController::class, 'toggle'], 'wishlist.toggle');

// Pages institutionnelles & interactives
$router->get('/contact', [PageController::class, 'contact'], 'contact');
$router->post('/contact', [PageController::class, 'postContact'], 'contact.post');
$router->get('/customisation', [PageController::class, 'custom'], 'custom');
$router->post('/customisation', [PageController::class, 'postCustom'], 'custom.post');
$router->get('/faq', [PageController::class, 'faq'], 'faq');
$router->get('/conditions-generales', [PageController::class, 'terms'], 'terms');
$router->get('/politique-confidentialite', [PageController::class, 'privacy'], 'privacy');

// PWA (Manifest + Service Worker pour ouvrir toujours sur l'Accueil)
$router->get('/manifest.json', [PageController::class, 'manifest'], 'pwa.manifest');
$router->get('/sw.js', [PageController::class, 'serviceWorker'], 'pwa.sw');
