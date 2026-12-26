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
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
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
        int $maxBytes = 5242880,
        string $fieldName = 'image'
    ): ?string {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new ValidationException([$fieldName => 'Erreur lors du téléversement du fichier.']);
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

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) ($finfo->file($tmpPath) ?: '');
        if (!isset(self::MIME_TO_EXT[$mime])) {
            throw new ValidationException([$fieldName => 'Format d\'image non autorisé (JPG, PNG, WEBP ou GIF uniquement).']);
        }

        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo === false || ($imgInfo[0] ?? 0) < 1 || ($imgInfo[1] ?? 0) < 1) {
            throw new ValidationException([$fieldName => 'Le fichier ne correspond pas à une image valide.']);
        }

        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new ValidationException([$fieldName => 'Impossible de préparer le dossier de destination.']);
        }

        $ext = self::MIME_TO_EXT[$mime];
        $filename = $filenamePrefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destination = rtrim($targetDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new ValidationException([$fieldName => 'Échec de l\'enregistrement de l\'image.']);
        }

        return trim($publicPrefix, '/') . '/' . $filename;
    }
}
