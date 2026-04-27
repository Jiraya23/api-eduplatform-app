<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Contracts\Repositories\QuizRepositoryInterface;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Reponse;
use App\Services\QuizService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * QuizService Test
 * 
 * Tests de la logique métier des quiz.
 */
final class QuizServiceTest extends TestCase
{
    private QuizRepositoryInterface $quizRepository;
    private QuizService $service;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->quizRepository = Mockery::mock(QuizRepositoryInterface::class);
        $this->service = new QuizService($this->quizRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    #[Test]
    public function it_returns_quiz_with_questions(): void
    {
        // Arrange
        $quizId = 1;
        $mockQuiz = Mockery::mock(Quiz::class);
        
        $this->quizRepository
            ->shouldReceive('findById')
            ->once()
            ->with($quizId, ['questions.reponses', 'lecon'])
            ->andReturn($mockQuiz);

        // Act
        $result = $this->service->getQuizWithQuestions($quizId);

        // Assert
        $this->assertSame($mockQuiz, $result);
    }

    #[Test]
    public function it_returns_quiz_by_lecon(): void
    {
        // Arrange
        $leconId = 5;
        $mockQuiz = Mockery::mock(Quiz::class);
        
        $this->quizRepository
            ->shouldReceive('findByLeconId')
            ->once()
            ->with($leconId)
            ->andReturn($mockQuiz);

        // Act
        $result = $this->service->getQuizByLecon($leconId);

        // Assert
        $this->assertSame($mockQuiz, $result);
    }

    #[Test]
    public function it_calculates_score_for_qcm_quiz(): void
    {
        // Arrange
        $quizId = 1;
        
        $reponse1 = Mockery::mock(Reponse::class)->makePartial();
        $reponse1->id = 10;
        $reponse1->est_correcte = true;
        
        $reponse2 = Mockery::mock(Reponse::class)->makePartial();
        $reponse2->id = 11;
        $reponse2->est_correcte = true;
        
        $question = Mockery::mock(Question::class)->makePartial();
        $question->id = 1;
        $question->type = 'QCM';
        $question->reponses = new Collection([$reponse1, $reponse2]);
        
        $mockQuiz = Mockery::mock(Quiz::class)->makePartial();
        $mockQuiz->questions = new Collection([$question]);
        $mockQuiz->score_minimal = 70;
        
        $this->quizRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockQuiz);

        // Act - Réponses correctes
        $result = $this->service->submitQuiz($quizId, [
            $question->id => [10, 11], // IDs des bonnes réponses
        ]);

        // Assert
        $this->assertEquals(1, $result['score']);
        $this->assertEquals(1, $result['total']);
        $this->assertEquals(100, $result['percentage']);
        $this->assertTrue($result['passed']);
    }

    #[Test]
    public function it_calculates_score_for_vrai_faux_quiz(): void
    {
        // Arrange
        $quizId = 1;
        
        $reponseVrai = Mockery::mock(Reponse::class)->makePartial();
        $reponseVrai->id = 10;
        $reponseVrai->est_correcte = true;
        
        $reponseFaux = Mockery::mock(Reponse::class)->makePartial();
        $reponseFaux->id = 11;
        $reponseFaux->est_correcte = false;
        
        $question = Mockery::mock(Question::class)->makePartial();
        $question->id = 1;
        $question->type = 'VRAI_FAUX';
        $question->reponses = new Collection([$reponseVrai, $reponseFaux]);
        
        $mockQuiz = Mockery::mock(Quiz::class)->makePartial();
        $mockQuiz->questions = new Collection([$question]);
        $mockQuiz->score_minimal = 50;
        
        $this->quizRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockQuiz);

        // Act - Réponse correcte
        $result = $this->service->submitQuiz($quizId, [
            $question->id => 10, // ID de la bonne réponse
        ]);

        // Assert
        $this->assertEquals(1, $result['score']);
        $this->assertTrue($result['passed']);
    }

    #[Test]
    public function it_fails_quiz_when_score_below_minimum(): void
    {
        // Arrange
        $quizId = 1;
        
        $reponse1 = Mockery::mock(Reponse::class)->makePartial();
        $reponse1->id = 10;
        $reponse1->est_correcte = true;
        
        $question = Mockery::mock(Question::class)->makePartial();
        $question->id = 1;
        $question->type = 'VRAI_FAUX';
        $question->reponses = new Collection([$reponse1]);
        
        $mockQuiz = Mockery::mock(Quiz::class)->makePartial();
        $mockQuiz->questions = new Collection([$question]);
        $mockQuiz->score_minimal = 100; // Très difficile
        
        $this->quizRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockQuiz);

        // Act - Réponse incorrecte
        $result = $this->service->submitQuiz($quizId, [
            $question->id => 99, // Mauvaise réponse
        ]);

        // Assert
        $this->assertEquals(0, $result['score']);
        $this->assertEquals(0, $result['percentage']);
        $this->assertFalse($result['passed']);
    }

    #[Test]
    public function it_throws_exception_when_quiz_not_found(): void
    {
        // Arrange
        $quizId = 999;
        
        $this->quizRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn(null);

        // Act & Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Quiz non trouvé');
        
        $this->service->submitQuiz($quizId, []);
    }

    #[Test]
    public function it_creates_quiz(): void
    {
        // Arrange
        $leconId = 5;
        $titre = 'Test Quiz';
        $scoreMinimal = 70;
        $mockQuiz = Mockery::mock(Quiz::class);
        
        $this->quizRepository
            ->shouldReceive('create')
            ->once()
            ->with([
                'lecon_id' => $leconId,
                'titre' => $titre,
                'score_minimal' => $scoreMinimal,
            ])
            ->andReturn($mockQuiz);

        // Act
        $result = $this->service->createQuiz($leconId, $titre, $scoreMinimal);

        // Assert
        $this->assertSame($mockQuiz, $result);
    }

    #[Test]
    public function it_adds_question_to_quiz(): void
    {
        // Arrange
        $quizId = 1;
        $texte = 'Question test ?';
        $type = 'QCM';
        
        $mockQuestion = Mockery::mock(Question::class)->makePartial();
        $mockQuestion->id = 10;
        
        $this->quizRepository
            ->shouldReceive('addQuestion')
            ->once()
            ->with($quizId, [
                'texte' => $texte,
                'type' => $type,
            ])
            ->andReturn($mockQuestion);

        // Act
        $questionId = $this->service->addQuestion($quizId, $texte, $type);

        // Assert
        $this->assertEquals(10, $questionId);
    }

    #[Test]
    public function it_deletes_quiz(): void
    {
        // Arrange
        $quizId = 1;
        
        $this->quizRepository
            ->shouldReceive('delete')
            ->once()
            ->with($quizId)
            ->andReturn(true);

        // Act
        $result = $this->service->deleteQuiz($quizId);

        // Assert
        $this->assertTrue($result);
    }
}
