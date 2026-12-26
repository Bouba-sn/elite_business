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

        // Secure MIME-verified upload (max 10 MB)
        $imagePath = FileUpload::storeImage(
            $request->file('custom_image'),
            dirname(__DIR__, 2) . '/public/uploads/custom',
            'uploads/custom',
            'custom',
            10485760,
            'custom_image'
        );

        Database::insert('custom_requests', [
            'name' => $validated['name'],
            'email' => null,
            'phone' => $validated['phone'],
            'computer_type' => $validated['computer_type'],
            'dimensions' => $validated['dimensions'] ?? null,
            'budget' => !empty($validated['budget']) ? $validated['budget'] : '5 000 FCFA',
            'usage_type' => $validated['usage_type'],
            'ram' => null,
            'storage' => $validated['storage'] ?? 'Seulement le dessus (5 000 FCFA)',
            'gpu' => null,
            'cpu' => null,
            'notes' => $validated['notes'] ?? null,
            'image_path' => $imagePath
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
}
