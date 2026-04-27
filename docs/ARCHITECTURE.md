# Architecture SOLID - EduPlatform API

## Vue d'ensemble

Architecture en couches avec Repository Pattern et Dependency Injection.

```
┌─────────────────────────────────────────────────────────────┐
│  Controllers (HTTP)                                         │
│  ├── FormationController                                    │
│  └── ...                                                    │
├─────────────────────────────────────────────────────────────┤
│  Services (Business Logic)                                  │
│  ├── FormationService                                       │
│  ├── LeconService                                           │
│  └── AuthService                                            │
├─────────────────────────────────────────────────────────────┤
│  Contracts/Interfaces                                     │
│  ├── FormationRepositoryInterface                           │
│  ├── LeconRepositoryInterface                               │
│  └── ...                                                    │
├─────────────────────────────────────────────────────────────┤
│  Repositories (Data Access)                                 │
│  ├── Eloquent/FormationRepository                           │
│  ├── Eloquent/LeconRepository                               │
│  └── Cache/... (découplé)                                   │
├─────────────────────────────────────────────────────────────┤
│  Models (Eloquent + JTI Trait)                            │
│  ├── Formation                                              │
│  ├── Lecon                                                  │
│  └── ...                                                    │
├─────────────────────────────────────────────────────────────┤
│  Database                                                   │
│  ├── base_entities (parent JTI)                             │
│  ├── formations, lecons, ... (enfants JTI)                  │
│  └── user_roles, role_permissions (pivots)                  │
└─────────────────────────────────────────────────────────────┘
```

---

## Principes SOLID appliqués

### S - Single Responsibility Principle (SRP)

```php
// ❌ Avant: Une classe qui fait tout
class FormationManager {
    public function getAll() { ... }
    public function sendEmail() { ... }      // ❌ Pas son job
    public function formatData() { ... }     // ❌ Pas son job
}

// ✅ Après: Responsabilités séparées
class FormationRepository { ... }     // Accès données
class FormationService { ... }       // Logique métier  
class FormationController { ... }     // HTTP
class FormationResource { ... }      // Formatage JSON
```

### O - Open/Closed Principle (OCP)

```php
// ✅ Extension sans modification
interface FormationRepositoryInterface { ... }

class EloquentFormationRepository implements ... { ... }
class CacheFormationRepository implements ... {      // Nouvelle implémentation
    public function __construct(
        private FormationRepositoryInterface $repository  // Décorateur
    ) {}
}
```

### L - Liskov Substitution Principle (LSP)

Toutes les implémentations de `FormationRepositoryInterface` sont interchangeables.

```php
// Peut injecter n'importe quelle implémentation
public function __construct(
    FormationRepositoryInterface $repository  // Eloquent, Cache, ou Mock
) {}
```

### I - Interface Segregation Principle (ISP)

```php
// ✅ Petites interfaces spécialisées
interface FormationRepositoryInterface { ... }    // CRUD Formation
interface InscriptionRepositoryInterface { ... }   // CRUD Inscription
interface SearchableInterface { ... }              // Recherche seule
```

### D - Dependency Inversion Principle (DIP)

```php
// ❌ Avant: Dépendance concrète
class FormationService {
    private $repository;
    public function __construct() {
        $this->repository = new FormationRepository();  // ❌ Couplage fort
    }
}

// ✅ Après: Dépendance abstraite
class FormationService {
    public function __construct(
        private FormationRepositoryInterface $repository  // ✅ Injection
    ) {}
}
```

---

## Flux d'une requête

```
Request
    ↓
Route → FormationController::show($id)
    ↓
FormationService::getFormationDetail($id)    [logique métier]
    ↓
FormationRepository::findById($id)           [accès données]
    ↓
Eloquent → SQL → Database
    ↓
Formation Model → JSON Resource
    ↓
Response JSON
```

---

## Avantages de cette architecture

| Avantage | Explication |
|----------|-------------|
| **Testable** | Repositories mockables, pas besoin de base de données |
| **Flexible** | Change de DB (Eloquent → Mongo, Redis) sans toucher le Service |
| **Maintenable** | Chaque couche isolée, modifications localisées |
| **Débuggable** | Logs par couche, stack trace claire |
| **Évolutif** | Ajoute Cache, Events, Notifications facilement |

---

## Créer un nouveau Repository

1. **Interface** dans `app/Contracts/Repositories/` :
```php
interface QuizRepositoryInterface {
    public function findById(int $id): ?Quiz;
    public function create(array $data): Quiz;
}
```

2. **Implémentation** dans `app/Repositories/Eloquent/` :
```php
class QuizRepository implements QuizRepositoryInterface { ... }
```

3. **Binding** dans `RepositoryServiceProvider` :
```php
$this->app->bind(
    QuizRepositoryInterface::class,
    QuizRepository::class
);
```

4. **Utilisation** par injection :
```php
public function __construct(
    private QuizRepositoryInterface $quizRepository
) {}
```
