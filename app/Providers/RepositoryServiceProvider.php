<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Repositories\CategorieRepositoryInterface;
use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Contracts\Repositories\LeconRepositoryInterface;
use App\Contracts\Repositories\ModuleRepositoryInterface;
use App\Contracts\Repositories\QuizRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\Repositories\Eloquent\CategorieRepository;
use App\Repositories\Eloquent\FormationRepository;
use App\Repositories\Eloquent\InscriptionRepository;
use App\Repositories\Eloquent\LeconRepository;
use App\Repositories\Eloquent\ModuleRepository;
use App\Repositories\Eloquent\QuizRepository;
use App\Repositories\Eloquent\UserRepository;
use Illuminate\Support\ServiceProvider;

/**
 * Repository Service Provider
 * 
 * Lie les interfaces aux implémentations concrètes.
 * Permet l'injection de dépendances et facilite les tests (mocking).
 * 
 * SOLID: Dependency Inversion Principle (DIP)
 * Les classes dépendent d'abstractions, pas d'implémentations concrètes.
 */
final class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     * Binding des interfaces aux implémentations.
     */
    public function register(): void
    {
        // Formation
        $this->app->bind(
            FormationRepositoryInterface::class,
            FormationRepository::class
        );

        // Leçon
        $this->app->bind(
            LeconRepositoryInterface::class,
            LeconRepository::class
        );

        // Catégorie
        $this->app->bind(
            CategorieRepositoryInterface::class,
            CategorieRepository::class
        );

        // User
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // Inscription
        $this->app->bind(
            InscriptionRepositoryInterface::class,
            InscriptionRepository::class
        );

        // Module
        $this->app->bind(
            ModuleRepositoryInterface::class,
            ModuleRepository::class
        );

        // Quiz
        $this->app->bind(
            QuizRepositoryInterface::class,
            QuizRepository::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
