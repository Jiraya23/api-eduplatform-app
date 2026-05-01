<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\FormationController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\LeconController;
use App\Http\Controllers\Api\AdminLeconController;
use App\Http\Controllers\Api\AdminQuizController;
use App\Http\Controllers\Api\AdminRessourceController;
use App\Http\Controllers\Api\FileUploadController;
use App\Http\Controllers\Api\PdfController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes publiques (sans auth) : catalogue, détail
| Routes protégées (Sanctum) : inscription, progression, admin
|
| SOLID: Controllers = requête/réponse uniquement
| La logique métier est dans Services, validation dans FormRequests
|
*/

// ============================================================
// ROUTES PUBLIQUES (sans authentification)
// ============================================================

// Authentification (Rate Limited)
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1')
    ->name('api.register');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.login');

// Catalogue public
Route::get('/formations', [FormationController::class, 'index'])->name('api.formations.index');
Route::get('/formations/featured', [FormationController::class, 'featured'])->name('api.formations.featured');
Route::get('/formations/search', [FormationController::class, 'search'])->name('api.formations.search');
Route::get('/formations/{id}', [FormationController::class, 'show'])->name('api.formations.show');

// Catégories
Route::get('/categories', [CategorieController::class, 'index'])->name('api.categories.index');
Route::get('/categories/{id}/formations', [CategorieController::class, 'formations'])->name('api.categories.formations');

// Fichiers (PDF, images, etc.) - accessible publiquement
Route::get('/files/{path}', [PdfController::class, 'serve'])->where('path', '.*')->name('api.files.serve');

// ============================================================
// ROUTES PROTÉGÉES (Sanctum + Rate Limit 60/min)
// ============================================================
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

    // User courant
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Enrollment direct sur formation
    Route::post('/formations/{id}/enroll', [FormationController::class, 'enroll'])->name('api.formations.enroll');

    // Inscriptions (apprenant)
    Route::get('/me/formations', [InscriptionController::class, 'myFormations'])->name('api.me.formations');
    Route::get('/me/stats', [InscriptionController::class, 'myStats'])->name('api.me.stats');
    Route::post('/inscriptions', [InscriptionController::class, 'store'])->name('api.inscriptions.store');
    Route::delete('/inscriptions/{formationId}', [InscriptionController::class, 'destroy'])->name('api.inscriptions.destroy');

    // Progression leçons
    Route::get('/lecons/{id}', [LeconController::class, 'show'])->name('api.lecons.show');
    Route::get('/lecons/{id}/next', [LeconController::class, 'next'])->name('api.lecons.next');
    Route::get('/lecons/{id}/previous', [LeconController::class, 'previous'])->name('api.lecons.previous');
    Route::post('/lecons/{id}/complete', [LeconController::class, 'complete'])->name('api.lecons.complete');

    // Quiz
    Route::get('/lecons/{leconId}/quiz', [QuizController::class, 'show'])->name('api.quiz.show');
    Route::post('/quizzes/{quizId}/submit', [QuizController::class, 'submit'])->name('api.quiz.submit');

    // ============================================================
    // ROUTES ADMIN (rôle: super_admin ou admin)
    // ============================================================
    Route::middleware('role:super_admin|admin')->prefix('admin')->group(function () {

        // Formations
        Route::get('/formations', [FormationController::class, 'adminIndex'])->name('api.admin.formations.index');
        Route::post('/formations', [FormationController::class, 'store'])->name('api.admin.formations.store');
        Route::put('/formations/{id}', [FormationController::class, 'update'])->name('api.admin.formations.update');
        Route::delete('/formations/{id}', [FormationController::class, 'destroy'])->name('api.admin.formations.destroy');
        Route::patch('/formations/{id}/publish', [FormationController::class, 'publish'])->name('api.admin.formations.publish');
        Route::patch('/formations/{id}/unpublish', [FormationController::class, 'unpublish'])->name('api.admin.formations.unpublish');

        // Catégories
        Route::post('/categories', [CategorieController::class, 'store'])->name('api.admin.categories.store');
        Route::put('/categories/{id}', [CategorieController::class, 'update'])->name('api.admin.categories.update');
        Route::delete('/categories/{id}', [CategorieController::class, 'destroy'])->name('api.admin.categories.destroy');

        // Inscriptions (gestion)
        Route::get('/formations/{formationId}/inscriptions', [InscriptionController::class, 'byFormation'])
            ->name('api.admin.inscriptions.by-formation');

        // Modules
        Route::get('/formations/{formationId}/modules', [ModuleController::class, 'index'])
            ->name('api.admin.modules.index');
        Route::post('/formations/{formationId}/modules', [ModuleController::class, 'store'])
            ->name('api.admin.modules.store');
        Route::patch('/formations/{formationId}/modules/reorder', [ModuleController::class, 'reorder'])
            ->name('api.admin.modules.reorder');
        Route::put('/modules/{id}', [ModuleController::class, 'update'])
            ->name('api.admin.modules.update');
        Route::delete('/modules/{id}', [ModuleController::class, 'destroy'])
            ->name('api.admin.modules.destroy');

        // Leçons (admin)
        Route::get('/lecons/{id}', [AdminLeconController::class, 'show'])
            ->name('api.admin.lecons.show');
        Route::get('/modules/{moduleId}/lecons', [AdminLeconController::class, 'index'])
            ->name('api.admin.lecons.index');
        Route::post('/modules/{moduleId}/lecons', [AdminLeconController::class, 'store'])
            ->name('api.admin.lecons.store');
        Route::put('/lecons/{id}', [AdminLeconController::class, 'update'])
            ->name('api.admin.lecons.update');
        Route::delete('/lecons/{id}', [AdminLeconController::class, 'destroy'])
            ->name('api.admin.lecons.destroy');
        Route::patch('/lecons/{id}/publish', [AdminLeconController::class, 'publish'])
            ->name('api.admin.lecons.publish');
        Route::patch('/lecons/{id}/unpublish', [AdminLeconController::class, 'unpublish'])
            ->name('api.admin.lecons.unpublish');

        // Ressources (admin)
        Route::get('/lecons/{leconId}/ressources', [AdminRessourceController::class, 'index'])
            ->name('api.admin.ressources.index');
        Route::post('/lecons/{leconId}/ressources', [AdminRessourceController::class, 'store'])
            ->name('api.admin.ressources.store');
        Route::delete('/ressources/{id}', [AdminRessourceController::class, 'destroy'])
            ->name('api.admin.ressources.destroy');

        // Upload de fichiers
        Route::post('/upload', [FileUploadController::class, 'upload'])
            ->name('api.admin.upload');

        // Quiz (admin)
        Route::get('/quizzes', [AdminQuizController::class, 'index'])
            ->name('api.admin.quizzes.index');
        Route::get('/quizzes/{id}', [AdminQuizController::class, 'show'])
            ->name('api.admin.quizzes.show');
        Route::post('/lecons/{leconId}/quiz', [AdminQuizController::class, 'store'])
            ->name('api.admin.quizzes.store');
        Route::put('/quizzes/{id}', [AdminQuizController::class, 'update'])
            ->name('api.admin.quizzes.update');
        Route::delete('/quizzes/{id}', [AdminQuizController::class, 'destroy'])
            ->name('api.admin.quizzes.destroy');

        // Questions (admin)
        Route::post('/quizzes/{quizId}/questions', [AdminQuizController::class, 'addQuestion'])
            ->name('api.admin.questions.store');
        Route::put('/questions/{id}', [AdminQuizController::class, 'updateQuestion'])
            ->name('api.admin.questions.update');
        Route::delete('/questions/{id}', [AdminQuizController::class, 'destroyQuestion'])
            ->name('api.admin.questions.destroy');

        // Users (admin)
        Route::get('/users', [UserController::class, 'index'])
            ->name('api.admin.users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])
            ->name('api.admin.users.show');
        Route::put('/users/{id}', [UserController::class, 'update'])
            ->name('api.admin.users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])
            ->name('api.admin.users.destroy');
        Route::patch('/users/{id}/role', [UserController::class, 'updateRole'])
            ->name('api.admin.users.role');
    });

});

// ============================================================
// ROUTE DE TEST / SANCTÉ
// ============================================================
Route::get('/health', fn() => response()->json(['status' => 'ok']))->name('api.health');
