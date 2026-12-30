<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = Category::getNavTree();
        $popularProducts = Product::getPopular(8);
        $promoProducts = Product::getPromo(4);
        $featuredProducts = Product::getFeatured(5);

        try {
            $customDesigns = Database::fetchAll(
                "SELECT * FROM custom_designs WHERE is_active = 1 ORDER BY display_order ASC, id DESC LIMIT 6"
            );
        } catch (\Throwable) {
            $customDesigns = [];
        }

        return $this->view('home/index', [
            'metaTitle' => 'Élite Business | Boutique en Ligne Multi-Univers à Dakar',
            'metaDescription' => 'Élite Business : votre boutique en ligne à Dakar pour High-Tech, Mode & Sneakers, Montres, Maison et Gaming avec vitrine 3D et livraison 24h.',
            'categories' => $categories,
            'popularProducts' => $popularProducts,
            'promoProducts' => $promoProducts,
            'featuredProducts' => $featuredProducts,
            'customDesigns' => $customDesigns
        ]);
    }
}
