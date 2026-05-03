<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * File Upload Controller
 */
final class FileUploadController extends Controller
{
    use ApiResponse;

    /**
     * POST /api/admin/upload
     * Upload un fichier (vidéo ou ressource)
     */
    public function upload(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'file' => 'required|file|max:204800', // Max 200MB
            'type' => 'required|string|in:video,ressource,image',
        ]);

        $file = $request->file('file');
        $type = $validated['type'];

        // Déterminer le dossier de stockage
        $folder = match($type) {
            'video'    => 'videos',
            'image'    => 'images',
            default    => 'ressources',
        };

        // Nettoyer le nom original (sans espaces ni caractères spéciaux)
        $originalName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
        $ext          = $file->getClientOriginalExtension();
        $baseName     = pathinfo($originalName, PATHINFO_FILENAME);
        $filename     = uniqid() . '_' . $baseName . '.' . $ext;

        // S'assurer que le dossier de destination existe
        $destDir = Storage::disk('public')->path($folder);
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        // Lire les métadonnées AVANT le déplacement (le fichier tmp est supprimé après)
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Déplacer le fichier manuellement (contourne le bug storeAs sur Windows/XAMPP)
        $destPath = $destDir . DIRECTORY_SEPARATOR . $filename;
        $moved = move_uploaded_file($file->getRealPath(), $destPath);

        // Fallback : si move_uploaded_file échoue, essayer storeAs
        if (!$moved) {
            $stored = $file->storeAs("public/{$folder}", $filename);
            if (!$stored) {
                return $this->errorResponse('Échec de l\'upload', 500);
            }
        }

        // Vérifier que le fichier est bien présent sur disque
        if (!file_exists($destPath)) {
            return $this->errorResponse('Fichier introuvable après upload', 500);
        }

        $url = url("/api/files/{$folder}/{$filename}");

        return $this->successResponse([
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'url' => $url,
            'size' => $fileSize,
            'mime_type' => $mimeType,
        ], 'Fichier uploadé avec succès');
    }
}
