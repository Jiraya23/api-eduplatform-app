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

        // Générer un nom unique
        $filename = uniqid() . '_' . $file->getClientOriginalName();

        // Stocker le fichier
        $path = $file->storeAs("public/{$folder}", $filename);

        if (!$path) {
            return $this->errorResponse('Échec de l\'upload', 500);
        }

        // Générer l'URL publique via l'endpoint /api/files (compatible CORS)
        $url = url("/api/files/{$folder}/{$filename}");

        return $this->successResponse([
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'url' => $url,
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ], 'Fichier uploadé avec succès');
    }
}
