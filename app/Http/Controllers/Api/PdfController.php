<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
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
    public function serve(string $path): Response|StreamedResponse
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

        // Chemin absolu sur le disque
        $absolutePath = Storage::disk('public')->path($safePath);

        // Déterminer le type MIME
        $ext = strtolower(pathinfo($safePath, PATHINFO_EXTENSION));
        $mimeMap = [
            'pdf'  => 'application/pdf',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
            'mp4'  => 'video/mp4',
            'webm' => 'video/webm',
            'mov'  => 'video/quicktime',
            'avi'  => 'video/x-msvideo',
        ];
        $mimeType = $mimeMap[$ext] ?? 'application/octet-stream';
        $isVideo  = str_starts_with($mimeType, 'video/');
        $fileSize = filesize($absolutePath);
        $filename = basename($safePath);

        // ── Range Request (nécessaire pour la lecture vidéo dans le navigateur) ──
        if ($isVideo && request()->hasHeader('Range')) {
            $range     = request()->header('Range');
            $ranges    = explode('=', $range, 2);
            $positions = explode('-', $ranges[1] ?? '0-');
            $start     = (int) ($positions[0] ?? 0);
            $end       = isset($positions[1]) && $positions[1] !== '' ? (int) $positions[1] : $fileSize - 1;
            $end       = min($end, $fileSize - 1);
            $length    = $end - $start + 1;

            $stream = fopen($absolutePath, 'rb');
            fseek($stream, $start);

            return response()->stream(
                function () use ($stream, $length) {
                    // Vider tous les buffers de sortie pour éviter le Content-Length mismatch
                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }
                    $remaining = $length;
                    while ($remaining > 0 && !feof($stream)) {
                        $chunk = min(1024 * 64, $remaining);
                        echo fread($stream, $chunk);
                        $remaining -= $chunk;
                        flush();
                    }
                    fclose($stream);
                },
                206,
                [
                    'Content-Type'   => $mimeType,
                    'Content-Range'  => "bytes {$start}-{$end}/{$fileSize}",
                    'Content-Length' => (string) $length,
                    'Accept-Ranges'  => 'bytes',
                    'Cache-Control'  => 'no-store',
                    'X-Accel-Buffering' => 'no',
                ]
            );
        }

        // ── Réponse standard (stream) pour PDF et autres ──
        $stream = fopen($absolutePath, 'rb');

        return response()->stream(
            function () use ($stream) {
                while (!feof($stream)) {
                    echo fread($stream, 1024 * 64);
                    flush();
                }
                fclose($stream);
            },
            200,
            [
                'Content-Type'        => $mimeType,
                'Content-Length'      => $fileSize,
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                'Accept-Ranges'       => 'bytes',
                'Cache-Control'       => 'public, max-age=3600',
            ]
        );
    }
}
