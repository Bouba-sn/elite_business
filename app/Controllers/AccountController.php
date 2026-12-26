<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Order;
use App\Models\User;

class AccountController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = Auth::id();
        $user = Auth::user();

        $ordersCount = (int) Database::value("SELECT COUNT(*) FROM orders WHERE user_id = :uid", ['uid' => $userId]);
        $totalSpent = (float) (Database::value("SELECT SUM(total) FROM orders WHERE user_id = :uid AND payment_status = 'paid'", ['uid' => $userId]) ?: 0);
        $recentOrders = Database::fetchAll("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC LIMIT 5", ['uid' => $userId]);
        $favoritesCount = (int) Database::value("SELECT COUNT(*) FROM favorites WHERE user_id = :uid", ['uid' => $userId]);

        return $this->view('account/index', [
            'metaTitle' => 'Mon Espace Client | Elite Business',
            'user' => $user,
            'ordersCount' => $ordersCount,
            'totalSpent' => $totalSpent,
            'recentOrders' => $recentOrders,
            'favoritesCount' => $favoritesCount
        ]);
    }

    public function orders(Request $request): Response
    {
        $userId = Auth::id();
        $orders = Database::fetchAll("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC", ['uid' => $userId]);

        return $this->view('account/orders', [
            'metaTitle' => 'Mes Commandes | Elite Business',
            'orders' => $orders
        ]);
    }

    public function orderDetail(Request $request, string $orderNumber): Response
    {
        $userId = Auth::id();
        $order = Order::findWithItems($orderNumber);

        if (!$order || (int) $order['user_id'] !== $userId) {
            $this->abort(404, 'Commande introuvable.');
        }

        return $this->view('account/order_detail', [
            'metaTitle' => "Détails Commande {$order['order_number']} | Elite Business",
            'order' => $order
        ]);
    }

    public function profile(Request $request): Response
    {
        $user = Auth::user();

        return $this->view('account/profile', [
            'metaTitle' => 'Mon Profil & Sécurité | Elite Business',
            'user' => $user
        ]);
    }

    public function updateProfile(Request $request): Response
    {
        $userId = Auth::id();
        $validated = $this->validate($request, [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'phone' => 'nullable|phone'
        ]);

        Database::update('users', [
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'phone' => $validated['phone'] ?? null
        ], 'id = :id', ['id' => $userId]);

        Auth::refreshUser();

        return $this->json([
            'success' => true,
            'message' => 'Profil mis à jour avec succès.'
        ]);
    }
}
