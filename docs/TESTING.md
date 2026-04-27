# Étape 8 — Tests PHPUnit

## Structure des Tests

```
tests/
├── Feature/
│   └── Controllers/
│       ├── AuthControllerTest.php      ← Tests d'intégration Auth
│       └── FormationControllerTest.php ← Tests d'intégration Formation
├── Unit/
│   └── Services/
│       ├── AuthServiceTest.php         ← Tests unitaires avec Mocking
│       ├── FormationServiceTest.php    ← Tests unitaires avec Mocking
│       └── InscriptionServiceTest.php  ← Tests unitaires avec Mocking
└── TestCase.php                        ← Base TestCase

database/
└── factories/
    ├── BaseEntityFactory.php           ← Factory pour JTI
    ├── CategorieFactory.php            ← Factory Catégorie
    ├── FormationFactory.php            ← Factory Formation
    └── InscriptionFactory.php          ← Factory Inscription
```

---

## Types de Tests

### 1. Tests Unitaires (Unit)

**Principe** : Tester la logique métier **sans** base de données.

**Outil** : Mockery pour simuler les repositories.

**Avantage** : Tests rapides, isolés, pas de dépendances.

```php
// tests/Unit/Services/FormationServiceTest.php
public function it_returns_paginated_catalog(): void
{
    // Mock du repository
    $mockPaginator = Mockery::mock(LengthAwarePaginator::class);
    
    $this->formationRepository
        ->shouldReceive('getPublished')
        ->once()
        ->with(9)
        ->andReturn($mockPaginator);

    // Test du service
    $result = $this->service->getCatalogue(9);
    
    $this->assertSame($mockPaginator, $result);
}
```

**Exécution** :
```bash
php artisan test --filter=FormationServiceTest
# ou
vendor/bin/phpunit tests/Unit/Services/FormationServiceTest.php
```

---

### 2. Tests d'Intégration (Feature)

**Principe** : Tester les endpoints API avec vraie base de données.

**Outil** : `RefreshDatabase` pour réinitialiser la DB entre les tests.

**Avantage** : Vérifie que tout fonctionne ensemble.

```php
// tests/Feature/Controllers/FormationControllerTest.php
public function it_returns_published_formations_list(): void
{
    // Arrange: Créer des données
    Formation::factory()->count(5)->create(['est_publiee' => true]);
    
    // Act: Appeler l'API
    $response = $this->getJson('/api/formations');
    
    // Assert: Vérifier la réponse
    $response->assertStatus(200)
        ->assertJsonCount(5, 'data');
}
```

**Exécution** :
```bash
php artisan test --filter=FormationControllerTest
```

---

## Commandes de Test

### Tous les tests
```bash
php artisan test
```

### Tests unitaires uniquement
```bash
php artisan test tests/Unit
```

### Tests feature uniquement
```bash
php artisan test tests/Feature
```

### Un fichier spécifique
```bash
php artisan test tests/Unit/Services/FormationServiceTest.php
```

### Avec couverture de code
```bash
php artisan test --coverage
```

### En mode watch (auto re-run)
```bash
php artisan test --watch
```

---

## Factories

Les factories créent des données de test rapidement :

```php
// Créer une formation
$formation = Formation::factory()->create();

// Créer 5 formations publiées
Formation::factory()->count(5)->published()->create();

// Créer une formation gratuite en vedette
$freeFeatured = Formation::factory()
    ->free()
    ->featured()
    ->create();

// Créer un user avec rôle
$user = User::factory()->create();
$user->assignRole('admin');
```

---

## Bonnes Pratiques

### 1. Nommage des tests

```php
// ✅ Bon
public function it_returns_paginated_catalog(): void
public function it_throws_exception_when_formation_not_published(): void
public function it_prevents_double_enrollment(): void

// ❌ Mauvais
public function test1(): void
public function catalog(): void
```

### 2. Structure AAA (Arrange, Act, Assert)

```php
public function it_enrolls_user(): void
{
    // ARRANGE - Préparer
    $user = User::factory()->create();
    $formation = Formation::factory()->published()->create();
    
    // ACT - Exécuter
    $response = $this->actingAs($user)
        ->postJson("/api/formations/{$formation->id}/enroll");
    
    // ASSERT - Vérifier
    $response->assertStatus(200);
    $this->assertDatabaseHas('inscriptions', [
        'user_id' => $user->id,
        'formation_id' => $formation->id,
    ]);
}
```

### 3. Testez les cas d'erreur

```php
public function it_returns_404_for_nonexistent_formation(): void
public function it_prevents_unauthorized_access(): void
public function it_validates_required_fields(): void
```

### 4. Mocking dans les tests unitaires

```php
// ✅ Isolez le service des dépendances
$this->repository->shouldReceive('findById')
    ->once()
    ->andReturn($mockFormation);

// ❌ N'appelez pas la vraie DB en test unitaire
$formation = Formation::find(1); // FAUX en test unitaire
```

---

## SOLID et Tests

| Principe | Application dans les Tests |
|----------|---------------------------|
| **SRP** | Chaque test vérifie UNE seule chose |
| **DIP** | Tests unitaires = mocks des repositories |
| **Isolation** | Tests ne dépendent pas de l'état de la DB |

---

## Configuration

### `phpunit.xml`

Déjà configuré par Laravel. Points clés :

```xml
<phpunit>
    <testsuites>
        <testsuite name="Unit">
            <directory>tests/Unit</directory>
        </testsuite>
        <testsuite name="Feature">
            <directory>tests/Feature</directory>
        </testsuite>
    </testsuites>
    
    <php>
        <env name="APP_ENV" value="testing"/>
        <env name="DB_CONNECTION" value="sqlite"/>
        <env name="DB_DATABASE" value=":memory:"/>
    </php>
</phpunit>
```

**Base de données** : SQLite en mémoire (`:memory:`) pour les tests → ultra rapide.

---

## Prochaines Étapes

- [ ] Ajouter des tests pour `LeconController`
- [ ] Ajouter des tests pour `QuizController`  
- [ ] Tests de performance (benchmark)
- [ ] Tests de sécurité (fuzzer)

---

## Résumé

| Aspect | Tests Unitaires | Tests Feature |
|--------|-----------------|---------------|
| **Vitesse** | Rapide (ms) | Plus lent (sec) |
| **Base de données** | Non (mocks) | Oui (SQLite) |
| **Scope** | Logique métier | End-to-end API |
| **Cassent si** | Code change | Contrat API change |

**Règle d'or** : 
- Tests unitaires pour la logique métier complexe
- Tests feature pour les endpoints critiques
- **Couverture minimum recommandée** : 70-80%
