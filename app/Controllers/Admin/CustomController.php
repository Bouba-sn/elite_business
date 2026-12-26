<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class CustomController extends Controller
{
    public function index(Request $request): Response
    {
        $designs = Database::fetchAll(
            "SELECT * FROM custom_designs ORDER BY display_order ASC, id DESC"
        );

        $requests = Database::fetchAll(
            "SELECT * FROM custom_requests ORDER BY id DESC"
        );

        $pendingRequestsCount = (int) Database::value(
            "SELECT COUNT(*) FROM custom_requests WHERE status = 'new'"
        );

        return $this->view('admin/custom/index', [
            'metaTitle' => 'Designs de Customisation & Demandes Clients | Elite Business Admin',
            'designs' => $designs,
            'requests' => $requests,
            'pendingRequestsCount' => $pendingRequestsCount
        ], 'layouts/admin');
    }

    public function storeDesign(Request $request): Response
    {
        $title = trim((string) $request->input('title', ''));
        if (empty($title)) {
            $this->error('Le titre du design est obligatoire.');
            return $this->back();
        }

        $description = trim((string) $request->input('description', ''));
        $price = (float) $request->input('price', 5000);
        $displayOrder = (int) $request->input('display_order', 0);
        $isActive = $request->input('is_active') ? 1 : 0;

        // Image upload handling
        $file = $request->file('image');
        $imagePath = 'custom/skin-marble-gold.jpg'; // default fallback

        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts, true)) {
                $targetDir = dirname(__DIR__, 3) . '/public/assets/images/custom';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                $filename = 'skin_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
                    $imagePath = 'custom/' . $filename;
                }
            }
        } elseif (!empty($request->input('existing_image'))) {
            $imagePath = trim((string) $request->input('existing_image'));
        }

        Database::insert('custom_designs', [
            'title' => $title,
            'description' => $description ?: null,
            'image' => $imagePath,
            'price' => $price,
            'display_order' => $displayOrder,
            'is_active' => $isActive
        ]);

        $this->success("Le design « {$title} » a été ajouté avec succès !");
        return $this->redirect(route('admin.custom'));
    }

    public function updateDesign(Request $request, string|int $id): Response
    {
        $design = Database::fetch("SELECT * FROM custom_designs WHERE id = :id", ['id' => $id]);
        if (!$design) {
            $this->abort(404, 'Design introuvable.');
        }

        $title = trim((string) $request->input('title', ''));
        if (empty($title)) {
            $this->error('Le titre du design est obligatoire.');
            return $this->back();
        }

        $description = trim((string) $request->input('description', ''));
        $price = (float) $request->input('price', $design['price']);
        $displayOrder = (int) $request->input('display_order', $design['display_order']);
        $isActive = $request->input('is_active') ? 1 : 0;
        $imagePath = $design['image'];

        // Optional new image
        $file = $request->file('image');
        if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowedExts, true)) {
                $targetDir = dirname(__DIR__, 3) . '/public/assets/images/custom';
                if (!is_dir($targetDir)) {
                    @mkdir($targetDir, 0755, true);
                }
                $filename = 'skin_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $targetDir . '/' . $filename)) {
                    $imagePath = 'custom/' . $filename;
                }
            }
        }

        Database::query(
            "UPDATE custom_designs SET title = :t, description = :d, image = :img, price = :p, display_order = :ord, is_active = :act WHERE id = :id",
            [
                't' => $title,
                'd' => $description ?: null,
                'img' => $imagePath,
                'p' => $price,
                'ord' => $displayOrder,
                'act' => $isActive,
                'id' => $id
            ]
        );

        $this->success("Le design « {$title} » a été mis à jour !");
        return $this->redirect(route('admin.custom'));
    }

    public function destroyDesign(Request $request, string|int $id): Response
    {
        $design = Database::fetch("SELECT * FROM custom_designs WHERE id = :id", ['id' => $id]);
        if (!$design) {
            $this->error('Design introuvable.');
            return $this->back();
        }

        Database::delete('custom_designs', 'id = :id', ['id' => $id]);

        $this->success("Le design « {$design['title']} » a été supprimé.");
        return $this->redirect(route('admin.custom'));
    }

    public function updateRequestStatus(Request $request, string|int $id): Response
    {
        $status = (string) $request->input('status', 'new');
        $validStatuses = ['new', 'contacted', 'quoted', 'closed'];

        if (!in_array($status, $validStatuses, true)) {
            $this->error('Statut invalide.');
            return $this->back();
        }

        Database::query(
            "UPDATE custom_requests SET status = :s WHERE id = :id",
            ['s' => $status, 'id' => $id]
        );

        if ($request->isAjax()) {
            return $this->json(['success' => true, 'message' => 'Statut mis à jour avec succès.']);
        }

        $this->success('Statut de la demande mis à jour.');
        return $this->redirect(route('admin.custom') . '#requests');
    }
}
