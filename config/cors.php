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

    'exposed_headers' => ['Content-Range', 'Accept-Ranges', 'Content-Length', 'Content-Type'],

    'max_age' => 0,

    // true car on utilise credentials (cookies pour le middleware Next.js + tokens)
    'supports_credentials' => true,
];