<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\FileUpload;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;

class PageController extends Controller
{
    public function contact(Request $request): Response
    {
        return $this->view('pages/contact', [
            'metaTitle' => 'Contactez Elite Business Dakar | Support & Vente Informatique',
            'metaDescription' => 'Besoin d\'un conseil, d\'un devis ou d\'une assistance ? Contactez notre équipe informatique par téléphone, WhatsApp ou formulaire.'
        ]);
    }

    public function postContact(Request $request): Response
    {
        $rateKey = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json(['success' => false, 'message' => "Trop de messages envoyés. Réessayez dans {$seconds} secondes."], 429);
        }
        RateLimiter::hit($rateKey, 900);

        $validated = $this->validate($request, [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|phone',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10',
        ]);

        Database::insert('contact_messages', $validated);

        return $this->json([
            'success' => true,
            'message' => 'Votre message a bien été envoyé ! Notre équipe vous répondra dans les plus brefs délais.'
        ]);
    }

    public function custom(Request $request): Response
    {
        $designs = Database::fetchAll("SELECT * FROM custom_designs WHERE is_active = 1 ORDER BY display_order ASC, id DESC");

        return $this->view('pages/custom', [
            'metaTitle' => 'Customisation & Personnalisation PC | Elite Business Atelier Dakar',
            'metaDescription' => 'Faites customiser votre PC portable ou Tour avec nos designs artistiques exclusifs : skins vinyle haute résistance, finitions luxe, mangas, et créations sur-mesure à Dakar.',
            'designs' => $designs
        ]);
    }

    public function postCustom(Request $request): Response
    {
        $rateKey = 'custom_req:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json(['success' => false, 'message' => "Trop de demandes envoyées. Réessayez dans {$seconds} secondes."], 429);
        }
        RateLimiter::hit($rateKey, 900);

        $validated = $this->validate($request, [
            'name' => 'required|string|max:100',
            'phone' => 'required|phone',
            'computer_type' => 'required|string',
            'dimensions' => 'nullable|string',
            'budget' => 'nullable|string',
            'usage_type' => 'required|string',
            'storage' => 'nullable|string',
            'notes' => 'nullable|string'
        ]);

        // Secure MIME-verified upload (compatible Laragon & InfinityFree, max 8 MB)
        $root = dirname(__DIR__, 2);
        $uploadDir = is_dir($root . '/public/assets/images') && is_file($root . '/public/index.php')
            ? $root . '/public/assets/images/custom/requests'
            : $root . '/assets/images/custom/requests';

        $imagePath = FileUpload::storeImage(
            $request->file('custom_image'),
            $uploadDir,
            'custom/requests',
            'req',
            8388608,
            'custom_image'
        );

        $notesParts = [];
        if (!empty($validated['dimensions'])) {
            $notesParts[] = 'Modèle / Taille : ' . trim((string) $validated['dimensions']);
        }
        if (!empty($validated['notes'])) {
            $notesParts[] = trim((string) $validated['notes']);
        }
        if ($imagePath !== null) {
            $notesParts[] = 'Image : ' . $imagePath;
        }

        Database::insert('custom_requests', [
            'name' => mb_substr((string) $validated['name'], 0, 100),
            'email' => 'client@elitebusiness.sn',
            'phone' => mb_substr((string) $validated['phone'], 0, 30),
            'computer_type' => mb_substr((string) $validated['computer_type'], 0, 50),
            'budget' => mb_substr(!empty($validated['budget']) ? (string) $validated['budget'] : '5 000 FCFA', 0, 50),
            'usage_type' => mb_substr((string) $validated['usage_type'], 0, 50),
            'ram' => null,
            'storage' => mb_substr((string) ($validated['storage'] ?? 'Demande web'), 0, 50),
            'gpu' => null,
            'cpu' => !empty($validated['dimensions']) ? mb_substr((string) $validated['dimensions'], 0, 50) : null,
            'notes' => !empty($notesParts) ? implode(' | ', $notesParts) : null,
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Votre demande de customisation a bien été enregistrée ! Notre équipe vous contactera sur WhatsApp.'
        ]);
    }

    public function faq(Request $request): Response
    {
        return $this->view('pages/faq', [
            'metaTitle' => 'Foire Aux Questions (FAQ) | Elite Business',
            'metaDescription' => 'Toutes les réponses sur les commandes, les livraisons à Dakar et régions, les garanties et les paiements Wave & OM.'
        ]);
    }

    public function terms(Request $request): Response
    {
        return $this->view('pages/terms', [
            'metaTitle' => 'Conditions Générales de Vente (CGV) | Elite Business'
        ]);
    }

    public function privacy(Request $request): Response
    {
        return $this->view('pages/privacy', [
            'metaTitle' => 'Politique de Confidentialité | Elite Business'
        ]);
    }

    public function manifest(Request $request): Response
    {
        $homeUrl = rtrim(url('/'), '/') . '/';
        $manifest = [
            'id' => $homeUrl,
            'name' => 'Élite Business — Boutique 3.0 Dakar',
            'short_name' => 'Élite Business',
            'description' => 'High-Tech, Chaussures & Sneakers, Mode, Accessoires, Customisation et Maison à Dakar.',
            'start_url' => $homeUrl,
            'scope' => $homeUrl,
            'display' => 'standalone',
            'orientation' => 'portrait-primary',
            'background_color' => '#030926',
            'theme_color' => '#030926',
            'lang' => 'fr',
            'icons' => [
                [
                    'src' => asset('images/icon-192.png'),
                    'sizes' => '192x192',
                    'type' => 'image/png',
                    'purpose' => 'any maskable',
                ],
                [
                    'src' => asset('images/icon-512.png'),
                    'sizes' => '512x512',
                    'type' => 'image/png',
                    'purpose' => 'any maskable',
                ],
            ],
        ];

        return (new Response(
            json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?: '{}',
            200
        ))
            ->header('Content-Type', 'application/manifest+json; charset=utf-8')
            ->header('Cache-Control', 'no-cache, must-revalidate');
    }

    public function serviceWorker(Request $request): Response
    {
        $js = <<<'JS'
const CACHE_NAME = 'elite-business-pwa-v1';

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') {
        return;
    }
    event.respondWith(fetch(event.request));
});
JS;

        return (new Response($js, 200))
            ->header('Content-Type', 'application/javascript; charset=utf-8')
            ->header('Service-Worker-Allowed', '/')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
