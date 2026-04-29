<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

/**
 * PDF Controller
 * Sert les fichiers PDF avec les headers CORS appropriés
 */
final class PdfController extends Controller
{
    /**
     * GET /api/files/{path}
     * Sert un fichier stocké (PDF, images, etc.)
     *
     * @param string $path - Le chemin du fichier (ex: ressources/file.pdf)
     */
    public function serve(string $path): Response
    {
        // Sécurité : s'assurer qu'on ne peut pas accéder à des fichiers en dehors de storage/app/public
        $safePath = str_replace('..', '', $path);

        // Normaliser les séparateurs Windows vers Unix
        $safePath = str_replace('\\', '/', $safePath);

        // Logger pour déboguer
        \Log::debug('PdfController.serve', [
            'original_path' => $path,
            'safe_path' => $safePath,
            'disk' => 'public',
            'exists' => Storage::disk('public')->exists($safePath),
        ]);

        // Vérifier que le fichier existe
        if (!Storage::disk('public')->exists($safePath)) {
            abort(404, 'Fichier non trouvé');
        }

        // Récupérer le contenu du fichier
        $fileContent = Storage::disk('public')->get($safePath);

        // Déterminer le type MIME
        $mimeType = 'application/pdf';
        if (str_ends_with($safePath, '.png')) {
            $mimeType = 'image/png';
        } elseif (str_ends_with($safePath, '.jpg') || str_ends_with($safePath, '.jpeg')) {
            $mimeType = 'image/jpeg';
        } elseif (str_ends_with($safePath, '.gif')) {
            $mimeType = 'image/gif';
        }

        return response($fileContent)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . basename($safePath) . '"')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
