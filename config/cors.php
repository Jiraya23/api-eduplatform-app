<?php
// config/cors.php
//
// CORS = Cross-Origin Resource Sharing
// Quand Next.js (localhost:3000) appelle Laravel (localhost:8000),
// le navigateur bloque par défaut les requêtes entre origines différentes.
// Ce fichier dit à Laravel d'autoriser ces appels.

return [

    // Routes concernées par les règles CORS
    // On autorise toutes les routes /api/* et le endpoint sanctum
    'paths' => ['api/*'],

    // Méthodes HTTP autorisées
    // GET, POST, PUT, PATCH, DELETE, OPTIONS
    'allowed_methods' => ['*'],

    // Origines autorisées = nos frontends Next.js
    'allowed_origins' => [
        'http://localhost:3000', // ← Frontend apprenant/visiteur
        'http://localhost:3001', // ← Frontend admin
    ],

    'allowed_origins_patterns' => [],

    // Headers autorisés dans les requêtes entrantes
    // Authorization: Bearer <token> doit être autorisé
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // false car on n'utilise pas les cookies
    // On utilise les tokens Bearer dans le header Authorization
    'supports_credentials' => false,
];