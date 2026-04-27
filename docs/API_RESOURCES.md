# API Resources — Transformation JSON

## 📁 Structure

```
app/Http/Resources/
├── FormationResource.php      ← Formations (catalogue, détail, admin)
├── CategorieResource.php    ← Catégories
├── ModuleResource.php       ← Modules d'une formation
├── LeconResource.php        ← Leçons (vidéos, contenu)
├── QuizResource.php         ← Quiz avec questions
├── QuestionResource.php     ← Questions (QCM, Vrai-Faux)
├── ReponseResource.php      ← Réponses (masque est_correcte si besoin)
├── UserResource.php         ← Utilisateurs (sans données sensibles)
└── InscriptionResource.php  ← Inscriptions + progression
```

---

## 🎯 Avantages

### Avant (sans Resource)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "titre": "Laravel Pro",
    "base_entity_id": 42,      // ❌ Champ interne exposé
    "password": "***",          // ❌ Oups !
    "created_at": "2024-01-15 10:30:00"  // Format pas standard
  }
}
```

### Après (avec Resource)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "titre": "Laravel Pro",
    "categorie": { ... },
    "modules": [ ... ],
    "created_at": "2024-01-15T10:30:00.000000Z"  // ✅ ISO 8601
  }
}
```

---

## 🔧 Fonctionnalités des Resources

### 1. Champs conditionnels

```php
public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'titre' => $this->titre,
        // Affiché seulement sur la route 'formations.show'
        'description_detaillee' => $this->when(
            $request->routeIs('formations.show'), 
            $this->description_detaillee
        ),
        // Masqué avant submit quiz
        'est_correcte' => $this->when(
            $request->routeIs('quizzes.submit'), 
            $this->est_correcte
        ),
    ];
}
```

### 2. Relations chargées dynamiquement

```php
'categorie' => new CategorieResource($this->whenLoaded('categorie')),
'modules' => ModuleResource::collection($this->whenLoaded('modules')),
```

### 3. Compteurs

```php
'lecons_count' => $this->whenCounted('lecons'),
```

### 4. Dates formatées ISO 8601

```php
'created_at' => $this->created_at?->toISOString(),
```

---

## 📦 Utilisation dans les Controllers

```php
use App\Http\Resources\FormationResource;

// Une ressource
return $this->successResponse(
    new FormationResource($formation),
    'Formation récupérée'
);

// Collection paginée
return $this->paginatedResponse(
    FormationResource::collection($formations),
    'Formations récupérées'
);

// Collection simple
return $this->successResponse(
    CategorieResource::collection($categories),
    'Catégories récupérées'
);
```

---

## 🔐 Sécurité

| Resource | Champs sensibles masqués |
|----------|-------------------------|
| `UserResource` | `password`, `remember_token` |
| `ReponseResource` | `est_correcte` (sauf après submit) |
| `FormationResource` | `base_entity_id`, relations non chargées |

---

## 📝 Exemples de réponses

### Formation (liste)
```json
{
  "success": true,
  "message": "Formations récupérées",
  "data": [
    {
      "id": 1,
      "titre": "Laravel Avancé",
      "description": "Maîtrisez Laravel",
      "image_url": "https://...",
      "niveau": "AVANCE",
      "prix": 49.99,
      "badge": "POPULAR",
      "categorie": { "id": 2, "nom": "Backend" },
      "created_at": "2024-01-15T10:30:00.000000Z"
    }
  ],
  "meta": { "current_page": 1, "total": 42 }
}
```

### Formation (détail)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "titre": "Laravel Avancé",
    "description_detaillee": "Contenu long...",  // ← Visible ici
    "modules": [
      {
        "id": 1,
        "titre": "Routing",
        "lecons": [
          { "id": 1, "titre": "Basics", "duree_minutes": 15 }
        ]
      }
    ]
  }
}
```

### Quiz (GET)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "titre": "Testez vos connaissances",
    "questions": [
      {
        "id": 1,
        "texte": "Qu'est-ce que Laravel ?",
        "type": "QCM",
        "reponses": [
          { "id": 1, "texte": "Framework PHP" },  // ← Pas de est_correcte
          { "id": 2, "texte": "Librairie JS" }
        ]
      }
    ]
  }
}
```

### Quiz (POST submit)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "titre": "Testez vos connaissances",
    "questions": [
      {
        "id": 1,
        "texte": "Qu'est-ce que Laravel ?",
        "reponses": [
          { "id": 1, "texte": "Framework PHP", "est_correcte": true },  // ← Visible!
          { "id": 2, "texte": "Librairie JS", "est_correcte": false }
        ],
        "bonne_reponse": 1,
        "explication": "Laravel est un framework PHP."
      }
    ],
    "resultat": {
      "score": 8,
      "total": 10,
      "percentage": 80,
      "passed": true
    }
  }
}
```

---

## ✅ Récapitulatif

| Aspect | État |
|--------|------|
| 9 Resources créées | ✅ |
| Tous les controllers mis à jour | ✅ |
| Champs conditionnels (`when`, `whenLoaded`) | ✅ |
| Dates formatées ISO 8601 | ✅ |
| Sécurité (champs sensibles masqués) | ✅ |

---

**Prochaine étape** : Exécuter les migrations et tester l'API ! 🚀
