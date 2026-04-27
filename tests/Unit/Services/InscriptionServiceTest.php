<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Contracts\Repositories\FormationRepositoryInterface;
use App\Contracts\Repositories\InscriptionRepositoryInterface;
use App\Contracts\Repositories\UserRepositoryInterface;
use App\Models\Formation;
use App\Models\Inscription;
use App\Models\User;
use App\Services\InscriptionService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * InscriptionService Test
 * 
 * Tests avec mocking des repositories.
 */
final class InscriptionServiceTest extends TestCase
{
    private InscriptionRepositoryInterface $inscriptionRepository;
    private FormationRepositoryInterface $formationRepository;
    private UserRepositoryInterface $userRepository;
    private InscriptionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->inscriptionRepository = Mockery::mock(InscriptionRepositoryInterface::class);
        $this->formationRepository = Mockery::mock(FormationRepositoryInterface::class);
        $this->userRepository = Mockery::mock(UserRepositoryInterface::class);
        
        $this->service = new InscriptionService(
            $this->inscriptionRepository,
            $this->formationRepository,
            $this->userRepository
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    #[Test]
    public function it_enrolls_user_successfully(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        $mockFormation = Mockery::mock(Formation::class)->makePartial();
        $mockUser = Mockery::mock(User::class)->makePartial();
        $mockInscription = Mockery::mock(Inscription::class)->makePartial();
        
        $mockFormation->est_publiee = true;
        
        $this->formationRepository
            ->shouldReceive('findById')
            ->once()
            ->with($formationId)
            ->andReturn($mockFormation);

        $this->userRepository
            ->shouldReceive('findById')
            ->once()
            ->with($userId)
            ->andReturn($mockUser);

        $this->inscriptionRepository
            ->shouldReceive('isSubscribed')
            ->once()
            ->with($userId, $formationId)
            ->andReturn(false);

        $this->inscriptionRepository
            ->shouldReceive('subscribe')
            ->once()
            ->with($userId, $formationId)
            ->andReturn($mockInscription);

        // Act
        $result = $this->service->enrollUser($userId, $formationId);

        // Assert
        $this->assertSame($mockInscription, $result);
    }

    #[Test]
    public function it_throws_exception_when_user_not_found(): void
    {
        // Arrange
        $userId = 999;
        $formationId = 2;
        $mockFormation = Mockery::mock(Formation::class)->makePartial();
        
        $mockFormation->est_publiee = true;
        
        $this->formationRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockFormation);

        $this->userRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn(null);

        // Act & Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Utilisateur non trouvé');
        
        $this->service->enrollUser($userId, $formationId);
    }

    #[Test]
    public function it_throws_exception_when_formation_not_published(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        $mockFormation = Mockery::mock(Formation::class)->makePartial();
        
        $mockFormation->est_publiee = false;
        
        $this->formationRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockFormation);

        // Act & Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('pas encore disponible');
        
        $this->service->enrollUser($userId, $formationId);
    }

    #[Test]
    public function it_throws_exception_when_already_enrolled(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        $mockFormation = Mockery::mock(Formation::class)->makePartial();
        $mockUser = Mockery::mock(User::class)->makePartial();
        
        $mockFormation->est_publiee = true;
        
        $this->formationRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockFormation);

        $this->userRepository
            ->shouldReceive('findById')
            ->once()
            ->andReturn($mockUser);

        $this->inscriptionRepository
            ->shouldReceive('isSubscribed')
            ->once()
            ->andReturn(true);

        // Act & Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('déjà inscrit');
        
        $this->service->enrollUser($userId, $formationId);
    }

    #[Test]
    public function it_returns_user_formations(): void
    {
        // Arrange
        $userId = 1;
        $mockCollection = Mockery::mock(Collection::class);
        
        $this->inscriptionRepository
            ->shouldReceive('getByUser')
            ->once()
            ->with($userId)
            ->andReturn($mockCollection);

        // Act
        $result = $this->service->getUserFormations($userId);

        // Assert
        $this->assertSame($mockCollection, $result);
    }

    #[Test]
    public function it_returns_user_stats(): void
    {
        // Arrange
        $userId = 1;
        
        $inscription1 = Mockery::mock(Inscription::class)->makePartial();
        $inscription1->completion_pourcentage = 100;
        
        $inscription2 = Mockery::mock(Inscription::class)->makePartial();
        $inscription2->completion_pourcentage = 50;
        
        $inscription3 = Mockery::mock(Inscription::class)->makePartial();
        $inscription3->completion_pourcentage = 0;
        
        $collection = new Collection([$inscription1, $inscription2, $inscription3]);
        
        $this->inscriptionRepository
            ->shouldReceive('getByUser')
            ->once()
            ->with($userId)
            ->andReturn($collection);

        // Act
        $stats = $this->service->getUserStats($userId);

        // Assert
        $this->assertEquals([
            'total_formations' => 3,
            'completed' => 1,
            'in_progress' => 1,
            'average_progress' => 50.0,
            'certificates_earned' => 1,
        ], $stats);
    }

    #[Test]
    public function it_checks_access(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        
        $this->inscriptionRepository
            ->shouldReceive('isSubscribed')
            ->once()
            ->with($userId, $formationId)
            ->andReturn(true);

        // Act
        $result = $this->service->hasAccess($userId, $formationId);

        // Assert
        $this->assertTrue($result);
    }

    #[Test]
    public function it_unenrolls_user(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        
        $this->inscriptionRepository
            ->shouldReceive('isSubscribed')
            ->once()
            ->andReturn(true);

        $this->inscriptionRepository
            ->shouldReceive('unsubscribe')
            ->once()
            ->with($userId, $formationId)
            ->andReturn(true);

        // Act
        $result = $this->service->unenrollUser($userId, $formationId);

        // Assert
        $this->assertTrue($result);
    }

    #[Test]
    public function it_throws_exception_when_unenrolling_not_enrolled(): void
    {
        // Arrange
        $userId = 1;
        $formationId = 2;
        
        $this->inscriptionRepository
            ->shouldReceive('isSubscribed')
            ->once()
            ->andReturn(false);

        // Act & Assert
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('pas inscrit');
        
        $this->service->unenrollUser($userId, $formationId);
    }
}
