<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Secure image upload helper with real MIME inspection (finfo + getimagesize)
 * and strict extension derivation from validated MIME type.
 */
final class FileUpload
{
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/pjpeg' => 'jpg',
        'image/png' => 'png',
        'image/x-png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/avif' => 'avif',
    ];

    /**
     * Validates and stores an uploaded raster image.
     *
     * @return string|null Relative path under public/ (e.g. "products/prod_...png"), or null if no file was sent.
     * @throws ValidationException On invalid image, unsupported MIME type, or excessive size.
     */
    public static function storeImage(
        ?array $file,
        string $targetDir,
        string $publicPrefix,
        string $filenamePrefix,
        int $maxBytes = 8388608,
        string $fieldName = 'image'
    ): ?string {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $uploadErr = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadErr !== UPLOAD_ERR_OK) {
            throw new ValidationException([$fieldName => self::uploadErrorMessage($uploadErr)]);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_file($tmpPath) || !is_uploaded_file($tmpPath)) {
            throw new ValidationException([$fieldName => 'Fichier téléversé invalide.']);
        }

        $size = (int) ($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            $maxMb = (int) ceil($maxBytes / 1048576);
            throw new ValidationException([$fieldName => "L'image ne doit pas dépasser {$maxMb} Mo."]);
        }

        $mime = self::detectMime($tmpPath);
        if (!isset(self::MIME_TO_EXT[$mime])) {
            throw new ValidationException([
                $fieldName => 'Format d\'image non autorisé (JPG, PNG, WEBP, AVIF ou GIF uniquement).',
            ]);
        }

        if ($mime === 'image/avif') {
            if (!self::isValidAvif($tmpPath)) {
                throw new ValidationException([$fieldName => 'Le fichier AVIF ne correspond pas à une image valide.']);
            }
        } else {
            $imgInfo = @getimagesize($tmpPath);
            if ($imgInfo === false || ($imgInfo[0] ?? 0) < 1 || ($imgInfo[1] ?? 0) < 1) {
                throw new ValidationException([$fieldName => 'Le fichier ne correspond pas à une image valide.']);
            }
        }

        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new ValidationException([$fieldName => 'Impossible de préparer le dossier de destination des images.']);
        }

        $ext = self::MIME_TO_EXT[$mime];
        $filename = $filenamePrefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new ValidationException([$fieldName => 'Échec de l\'enregistrement de l\'image sur le serveur.']);
        }

        return trim($publicPrefix, '/') . '/' . $filename;
    }

    private static function detectMime(string $tmpPath): string
    {
        $mime = '';
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->file($tmpPath);
            if (is_string($detected) && $detected !== '') {
                $mime = strtolower(trim($detected));
            }
        }

        if ($mime === '' || $mime === 'application/octet-stream') {
            $imgInfo = @getimagesize($tmpPath);
            if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
                $mime = strtolower(trim((string) $imgInfo['mime']));
            } elseif (self::isValidAvif($tmpPath)) {
                $mime = 'image/avif';
            }
        }

        return $mime;
    }

    private static function isValidAvif(string $tmpPath): bool
    {
        $header = @file_get_contents($tmpPath, false, null, 0, 16);
        if (!is_string($header) || strlen($header) < 12) {
            return false;
        }
        return substr($header, 4, 4) === 'ftyp'
            && in_array(substr($header, 8, 4), ['avif', 'avis', 'mif1'], true);
    }

    private static function uploadErrorMessage(int $code): string
    {
        $iniLimit = (string) (ini_get('upload_max_filesize') ?: '2M');
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "L'image est trop volumineuse pour le serveur (limite actuelle : {$iniLimit}). Réduisez sa taille ou choisissez une autre photo.",
            UPLOAD_ERR_PARTIAL => 'Le téléversement de l\'image a été interrompu. Veuillez réessayer.',
            UPLOAD_ERR_NO_TMP_DIR => 'Erreur serveur : dossier temporaire manquant pour l\'envoi d\'image.',
            UPLOAD_ERR_CANT_WRITE => 'Erreur serveur : impossible d\'écrire l\'image sur le disque.',
            UPLOAD_ERR_EXTENSION => 'Le téléversement a été bloqué par une extension serveur.',
            default => 'Erreur lors du téléversement du fichier image.',
        };
    }
}
