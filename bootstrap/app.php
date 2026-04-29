<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',

        api: __DIR__.'/../routes/api.php',

        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
          // ── CORS ───────────────────────────────────────
        $middleware->prepend(\Illuminate\Http\Middleware\HandleCors::class);

          // ── Alias des middlewares Spatie ───────────────
        // Ces alias permettent d'écrire dans les routes :
        // ->middleware('role:admin')
        // ->middleware('permission:create-course')
        $middleware->alias([

            // Vérifie que l'utilisateur a un rôle précis
            // Usage : ->middleware('role:admin')
            // Usage : ->middleware('role:admin|student')
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,

            // Vérifie une permission précise
            // Usage : ->middleware('permission:create-course')
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,

            // Vérifie rôle OU permission
            // Usage : ->middleware('role_or_permission:admin|create-course')
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
          // ── Gestion globale des erreurs API ────────────
        // On s'assure que toutes les erreurs retournent du JSON
        // et non une page HTML (ce qui casserait Next.js)

        // Erreur 401 — Non authentifié
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié. Veuillez vous connecter.',
                ], 401);
            }
        });

        // RouteNotFoundException — route nommée introuvable (ex: route('connexion'))
        $exceptions->render(function (\Symfony\Component\Routing\Exception\RouteNotFoundException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié. Veuillez vous connecter.',
                ], 401);
            }
        });

        // Erreur 403 — Non autorisé (mauvais rôle/permission)
        $exceptions->render(function (\Spatie\Permission\Exceptions\UnauthorizedException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Accès refusé. Vous n\'avez pas les droits nécessaires.',
                ], 403);
            }
        });

        // Erreur 404 — Ressource introuvable
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ressource introuvable.',
                ], 404);
            }
        });

        // Erreur 422 — Validation échouée
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides.',
                    'errors'  => $e->errors(),
                ], 422);
            }
        });
    })->create();
