<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\Reponse;

interface QuizRepositoryInterface
{
    /**
     * Trouver un quiz par ID avec relations
     */
    public function findById(int $id, array $relations = []): ?Quiz;

    /**
     * Trouver le quiz d'une leçon
     */
    public function findByLeconId(int $leconId): ?Quiz;

    /**
     * Créer un quiz
     */
    public function create(array $data): Quiz;

    /**
     * Mettre à jour un quiz
     */
    public function update(int $id, array $data): Quiz;

    /**
     * Supprimer un quiz
     */
    public function delete(int $id): bool;

    /**
     * Ajouter une question au quiz
     */
    public function addQuestion(int $quizId, array $data): Question;

    /**
     * Ajouter une réponse à une question
     */
    public function addReponse(int $questionId, array $data): Reponse;

    /**
     * Supprimer une question
     */
    public function deleteQuestion(int $questionId): bool;

    /**
     * Supprimer une réponse
     */
    public function deleteReponse(int $reponseId): bool;
}
