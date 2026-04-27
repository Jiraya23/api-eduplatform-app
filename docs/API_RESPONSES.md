# Étape 7 — Réponses Standardisées & Sécurité

## 7.1 — ApiResponse Trait

### Fichier: `app/Traits/ApiResponse.php`

Standardise TOUTES les réponses JSON de l'API.

### Format Succès

```json
{
  "success": true,
  "message": "Formation récupérée",
  "data": { ... }
}
```

### Format Succès avec Pagination

```json
{
  "success": true,
  "message": "Formations récupérées",
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 9,
    "total": 42,
    "from": 1,
    "to": 9
  }
}
```

### Format Erreur

```json
{
  "success": false,
  "message": "Email ou mot de passe incorrect",
  "errors": { ... } // Optionnel (validation)
}
```

### Méthodes Disponibles

| Méthode | Code HTTP | Usage |
|---------|-----------|-------|
| `successResponse($data, $message)` | 200 | Succès générique |
| `paginatedResponse($paginator, $message)` | 200 | Liste paginée |
| `createdResponse($data, $message)` | 201 | Création réussie |
| `noContentResponse($message)` | 200 | Suppression |
| `errorResponse($message, $code, $errors)` | 400 | Erreur générique |
| `unauthorizedResponse($message)` | 401 | Non authentifié |
| `forbiddenResponse($message)` | 403 | Accès interdit |
| `notFoundResponse($message)` | 404 | Non trouvé |
| `validationErrorResponse($errors, $message)` | 422 | Validation |
| `tooManyRequestsResponse($message)` | 429 | Rate limit |
| `serverErrorResponse($message)` | 500 | Erreur serveur |

### Usage dans les Controllers

```php
use App\Traits\ApiResponse;

final class FormationController extends Controller
{
    use ApiResponse;
    
    public function show(int $id): JsonResponse
    {
        $formation = $this->service->find($id);
        
        if (!$formation) {
            return $this->notFoundResponse('Formation non trouvée');
        }
        
        return $this->successResponse($formation, 'Formation récupérée');
    }
}
```

---

## 7.2 — Rate Limiting

### Configuration `routes/api.php`

| Route | Limite | Période |
|-------|--------|---------|
| `POST /register` | 3 tentatives | 1 minute |
| `POST /login` | 5 tentatives | 1 minute |
| Routes authentifiées | 60 requêtes | 1 minute |

```php
// Authentification (Rate Limited)
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:3,1');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Routes protégées
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    // ...
});
```

### Réponse Rate Limit

```json
{
  "success": false,
  "message": "Trop de requêtes"
}
```
Status: **429 Too Many Requests**

---

## 7.3 — Middleware Rôles (Spatie)

Déjà configuré dans `bootstrap/app.php`:

```php
$middleware->alias([
    'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
    'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
]);
```

### Usage dans les Routes

```php
// Un rôle spécifique
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('role:admin');

// Plusieurs rôles possibles
Route::middleware('role:admin,formateur')->group(function () {
    // ...
});

// Permission spécifique
Route::post('/courses', [CourseController::class, 'store'])
    ->middleware('permission:create-course');
```

---

## 7.4 — Sanctum Token Expiration

### Configuration `.env`

```env
# Durée de vie des tokens (minutes)
SANCTUM_TOKEN_EXPIRATION=1440  # 24 heures
```

### Comportement

- Token expiré → **401 Unauthorized** automatique
- Géré par le middleware `auth:sanctum`

---

## 7.5 — Sécurisation Supplémentaire

### Vérifications dans les Services

| Vérification | Service | Méthode |
|--------------|---------|---------|
| Apprenant inscrit ? | `LeconService::getLeconForUser()` | Lance `RuntimeException` si non |
| Formation publiée ? | `FormationService::enrollUser()` | Lance `RuntimeException` si non |
| Quiz appartient à la leçon ? | `QuizService::submitQuiz()` | Vérifié implicitement par ID |

### Exemple: Contrôle d'accès Leçon

```php
// LeconService.php
public function getLeconForUser(int $leconId, int $userId): ?Lecon
{
    $lecon = $this->leconRepository->findById($leconId);
    
    // Vérifier l'accès
    $formationId = $lecon->module->formation_id;
    
    if (!$this->inscriptionRepository->isSubscribed($userId, $formationId)) {
        throw new \RuntimeException('Accès non autorisé : inscription requise');
    }
    
    return $lecon;
}
```

Le Controller retourne alors **403 Forbidden**:

```php
// LeconController.php
try {
    $lecon = $this->leconService->getLeconForUser($id, $userId);
} catch (\RuntimeException $e) {
    return $this->forbiddenResponse($e->getMessage());
}
```

---

## Récapitulatif Étapes

| Étape | Fichier(s) | SOLID |
|-------|-----------|-------|
| 1 | Migrations JTI | - |
| 2 | Models + Trait | - |
| 3 | Interfaces + Repositories | DIP |
| 4 | Services | SRP |
| 5 | FormRequests | SRP |
| 6 | Controllers + Routes | SRP |
| **7** | **ApiResponse + Sécurité** | **SRP + Consistance** |

---

## Prochaines Étapes Suggérées

1. **Tests** — PHPUnit + Mockery pour tester les Services
2. **API Resources** — Transformation JSON détaillée (si besoin)
3. **Documentation API** — Swagger/OpenAPI
4. **Frontend Integration** — Connecter avec Next.js
