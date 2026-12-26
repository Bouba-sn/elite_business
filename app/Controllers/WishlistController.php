<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class WishlistController extends Controller
{
    public function index(Request $request): Response
    {
        $userId = Auth::id();
        $favorites = Database::fetchAll(
            "SELECT p.*, c.name as category_name, c.slug as category_slug
             FROM favorites f
             JOIN products p ON p.id = f.product_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE f.user_id = :uid
             ORDER BY f.created_at DESC",
            ['uid' => $userId]
        );

        return $this->view('account/wishlist', [
            'metaTitle' => 'Mes Favoris | Elite Business',
            'favorites' => $favorites
        ]);
    }

    public function toggle(Request $request): Response
    {
        if (!Auth::check()) {
            return $this->json(['success' => false, 'message' => 'Connectez-vous pour ajouter aux favoris.', 'require_login' => true], 401);
        }

        $userId = Auth::id();
        $productId = $request->int('product_id');

        $exists = Database::fetch(
            "SELECT id FROM favorites WHERE user_id = :uid AND product_id = :pid LIMIT 1",
            ['uid' => $userId, 'pid' => $productId]
        );

        if ($exists) {
            Database::delete('favorites', 'id = :id', ['id' => $exists['id']]);
            $added = false;
            $msg = 'Produit retiré de vos favoris.';
        } else {
            Database::insert('favorites', ['user_id' => $userId, 'product_id' => $productId]);
            $added = true;
            $msg = 'Produit ajouté à vos favoris.';
        }

        $count = (int) Database::value("SELECT COUNT(*) FROM favorites WHERE user_id = :uid", ['uid' => $userId]);

        return $this->json([
            'success' => true,
            'added' => $added,
            'message' => $msg,
            'count' => $count
        ]);
    }
}
