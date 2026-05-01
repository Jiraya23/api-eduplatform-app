<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BaseEntity;
use App\Models\Categorie;
use App\Models\Formation;
use App\Models\Module;
use App\Models\Lecon;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Reponse;

class FormationSeeder extends Seeder
{
    /** Crée un BaseEntity puis le modèle associé en injectant base_entity_id */
    private function make(string $modelClass, string $entityType, array $attributes): object
    {
        $base = BaseEntity::create(['entity_type' => $entityType, 'is_active' => true]);
        return $modelClass::create(array_merge(['base_entity_id' => $base->id], $attributes));
    }

    public function run(): void
    {
        // ── 1. Catégories ────────────────────────────────────────
        $categories = [
            ['nom' => 'Développement Web',  'slug' => 'dev-web',     'icone' => '💻', 'couleur' => '#006e2f'],
            ['nom' => 'Data Science',        'slug' => 'data-science','icone' => '📊', 'couleur' => '#1e40af'],
            ['nom' => 'Design UX/UI',        'slug' => 'design-ux',   'icone' => '🎨', 'couleur' => '#7c3aed'],
            ['nom' => 'Marketing Digital',        'slug' => 'marketing',   'icone' => '📱', 'couleur' => '#b45309'],
            ['nom' => 'Cybersécurité',                'slug' => 'cybersecurite','icone' => '🔒', 'couleur' => '#dc2626'],
            ['nom' => 'Intelligence Artificielle',    'slug' => 'ia',          'icone' => '🤖', 'couleur' => '#7c3aed'],
            ['nom' => 'Management des SI',            'slug' => 'msi',         'icone' => '🏢', 'couleur' => '#0369a1'],
            ['nom' => 'DevOps',                       'slug' => 'devops',      'icone' => '⚙️', 'couleur' => '#ea580c'],
        ];

        $cats = [];
        foreach ($categories as $cat) {
            $existing = Categorie::where('slug', $cat['slug'])->first();
            $cats[$cat['slug']] = $existing ?? $this->make(
                Categorie::class,
                'categorie',
                array_merge($cat, ['est_active' => true, 'ordre_affichage' => 1])
            );
        }

        // ── 2. Formations ────────────────────────────────────────
        $formations = [
            [
                'titre'         => 'Développement Web Full-Stack avec React & Laravel',
                'description'   => 'Maîtrisez les technologies modernes du web pour créer des applications complètes, du frontend au backend.',
                'description_detaillee' => 'Ce programme intensif vous guide de zéro jusqu\'à la maîtrise complète du développement web full-stack. Vous apprendrez à construire des interfaces modernes avec React et des APIs robustes avec Laravel.',
                'image_url'     => 'https://images.unsplash.com/photo-1627398242454-45a1465c2479?w=800&q=80',
                'niveau'        => 'INTERMEDIAIRE',
                'duree_estimee' => '12 semaines',
                'prix'          => 0,
                'badge'         => 'FREE',
                'rating'        => 4.8,
                'review_count'  => 342,
                'instructor'    => 'Kofi Mensah',
                'instructor_role' => 'Senior Full-Stack Developer',
                'est_publiee'   => true,
                'est_featured'  => true,
                'categorie_slug' => 'dev-web',
                'modules' => [
                    [
                        'titre' => 'Introduction au Développement Web',
                        'icone' => '🌐',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Les bases du HTML5 et CSS3',          'duree_affichage' => '45 min', 'ordre' => 1],
                            ['titre' => 'JavaScript moderne (ES6+)',            'duree_affichage' => '60 min', 'ordre' => 2],
                            ['titre' => 'Introduction à React',                 'duree_affichage' => '50 min', 'ordre' => 3, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Backend avec Laravel',
                        'icone' => '⚙️',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Installation et configuration de Laravel', 'duree_affichage' => '30 min', 'ordre' => 1],
                            ['titre' => 'Routing et contrôleurs',                  'duree_affichage' => '55 min', 'ordre' => 2],
                            ['titre' => 'Eloquent ORM et migrations',              'duree_affichage' => '70 min', 'ordre' => 3, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'APIs REST & Authentification',
                        'icone' => '🔐',
                        'ordre' => 3,
                        'lecons' => [
                            ['titre' => 'Conception d\'une API REST',      'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Authentification avec Sanctum',   'duree_affichage' => '45 min', 'ordre' => 2],
                            ['titre' => 'Déploiement et CI/CD',            'duree_affichage' => '40 min', 'ordre' => 3],
                        ],
                    ],
                ],
            ],
            [
                'titre'         => 'Data Science & Machine Learning avec Python',
                'description'   => 'Apprenez à analyser des données, construire des modèles prédictifs et visualiser des insights avec Python.',
                'description_detaillee' => 'Une formation complète couvrant pandas, numpy, matplotlib, scikit-learn et les fondamentaux du deep learning.',
                'image_url'     => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800&q=80',
                'niveau'        => 'AVANCE',
                'duree_estimee' => '16 semaines',
                'prix'          => 49900,
                'badge'         => 'PREMIUM',
                'rating'        => 4.9,
                'review_count'  => 215,
                'instructor'    => 'Amara Diallo',
                'instructor_role' => 'Data Scientist chez Orange Africa',
                'est_publiee'   => true,
                'est_featured'  => true,
                'categorie_slug' => 'data-science',
                'modules' => [
                    [
                        'titre' => 'Python pour la Data Science',
                        'icone' => '🐍',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Numpy et manipulation de tableaux',   'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Pandas : DataFrames et Series',       'duree_affichage' => '65 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Machine Learning',
                        'icone' => '🤖',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Régression linéaire et logistique',   'duree_affichage' => '70 min', 'ordre' => 1],
                            ['titre' => 'Arbres de décision & Random Forest',  'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'         => 'Design UX/UI — De Zéro à Figma Expert',
                'description'   => 'Créez des interfaces intuitives et belles en maîtrisant les principes du design centré utilisateur.',
                'description_detaillee' => 'Ce cours vous apprend à concevoir des expériences digitales mémorables, de la recherche utilisateur au prototype interactif.',
                'image_url'     => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800&q=80',
                'niveau'        => 'DEBUTANT',
                'duree_estimee' => '8 semaines',
                'prix'          => 0,
                'badge'         => 'FREE',
                'rating'        => 4.7,
                'review_count'  => 489,
                'instructor'    => 'Fatima Ndiaye',
                'instructor_role' => 'UX Designer — Google Africa',
                'est_publiee'   => true,
                'est_featured'  => true,
                'categorie_slug' => 'design-ux',
                'modules' => [
                    [
                        'titre' => 'Fondamentaux du Design',
                        'icone' => '🎨',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Principes de design visuel',        'duree_affichage' => '40 min', 'ordre' => 1],
                            ['titre' => 'Théorie des couleurs et typographie','duree_affichage' => '50 min', 'ordre' => 2],
                            ['titre' => 'Introduction à Figma',              'duree_affichage' => '35 min', 'ordre' => 3, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'UX Research & Prototypage',
                        'icone' => '🔍',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Méthodes de recherche utilisateur',  'duree_affichage' => '45 min', 'ordre' => 1],
                            ['titre' => 'Wireframing et prototypes',           'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'         => 'Marketing Digital & Growth Hacking',
                'description'   => 'Stratégies concrètes pour acquérir des utilisateurs, fidéliser votre audience et faire croître votre business.',
                'description_detaillee' => 'Du SEO aux réseaux sociaux en passant par l\'email marketing et les publicités payantes, devenez un expert du marketing moderne.',
                'image_url'     => 'https://images.unsplash.com/photo-1533750349088-cd871a92f312?w=800&q=80',
                'niveau'        => 'DEBUTANT',
                'duree_estimee' => '6 semaines',
                'prix'          => 29900,
                'badge'         => 'PREMIUM',
                'rating'        => 4.6,
                'review_count'  => 178,
                'instructor'    => 'Ibrahima Sow',
                'instructor_role' => 'Head of Growth — Jumia',
                'est_publiee'   => true,
                'est_featured'  => false,
                'categorie_slug' => 'marketing',
                'modules' => [
                    [
                        'titre' => 'SEO & Contenu',
                        'icone' => '🔎',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Les bases du référencement naturel',  'duree_affichage' => '45 min', 'ordre' => 1],
                            ['titre' => 'Stratégie de contenu',                'duree_affichage' => '40 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            // ── Cybersécurité (4 formations) ──────────────────────
            [
                'titre'           => 'Cybersécurité — Les Fondamentaux',
                'description'     => 'Maîtrisez les bases de la sécurité informatique : menaces, protections et bonnes pratiques.',
                'description_detaillee' => 'Formation couvrant les cybermenaces actuelles, la cryptographie, les pare-feu et la sécurisation des systèmes.',
                'image_url'       => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800&q=80',
                'niveau'          => 'DEBUTANT',
                'duree_estimee'   => '20h',
                'prix'            => 0,
                'badge'           => 'FREE',
                'rating'          => 4.6,
                'review_count'    => 312,
                'instructor'      => 'Moussa Traoré',
                'instructor_role' => 'Expert Sécurité — Orange Cybersecure',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'cybersecurite',
                'modules' => [
                    [
                        'titre' => 'Introduction à la Cybersécurité',
                        'icone' => '🔒',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Les types de cybermenaces',          'duree_affichage' => '40 min', 'ordre' => 1],
                            ['titre' => 'Principes de la sécurité (CIA)',      'duree_affichage' => '35 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Cryptographie et Chiffrement',
                        'icone' => '🔐',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Chiffrement symétrique et asymétrique','duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'Certificats SSL/TLS',                  'duree_affichage' => '45 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Hacking Éthique & Tests d\'Intrusion',
                'description'     => 'Apprenez à tester la sécurité des systèmes comme un hacker éthique certifié.',
                'description_detaillee' => 'Techniques offensives légales : reconnaissance, exploitation, post-exploitation et rédaction de rapports.',
                'image_url'       => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '35h',
                'prix'            => 49000,
                'badge'           => 'BESTSELLER',
                'rating'          => 4.8,
                'review_count'    => 521,
                'instructor'      => 'Moussa Traoré',
                'instructor_role' => 'Expert Sécurité — Orange Cybersecure',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'cybersecurite',
                'modules' => [
                    [
                        'titre' => 'Reconnaissance & Scanning',
                        'icone' => '🕵️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'OSINT et collecte d\'informations',   'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Scanning avec Nmap',                  'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Exploitation & Post-Exploitation',
                        'icone' => '💣',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Metasploit Framework',                'duree_affichage' => '70 min', 'ordre' => 1],
                            ['titre' => 'Élévation de privilèges',             'duree_affichage' => '65 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Sécurité des Réseaux et Infrastructures',
                'description'     => 'Protégez vos réseaux d\'entreprise contre les intrusions et les attaques avancées.',
                'description_detaillee' => 'Firewalls, VPN, IDS/IPS, segmentation réseau et surveillance des menaces.',
                'image_url'       => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '28h',
                'prix'            => 39000,
                'badge'           => '',
                'rating'          => 4.5,
                'review_count'    => 198,
                'instructor'      => 'Aminata Koné',
                'instructor_role' => 'Network Security Engineer',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'cybersecurite',
                'modules' => [
                    [
                        'titre' => 'Firewalls & VPN',
                        'icone' => '🛡️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Configuration d\'un pare-feu',        'duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'Mise en place d\'un VPN site-à-site', 'duree_affichage' => '55 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Détection d\'Intrusions',
                        'icone' => '🚨',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Snort & Suricata',                    'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Analyse de logs et SIEM',             'duree_affichage' => '65 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Sécurité des Applications Web (OWASP)',
                'description'     => 'Identifiez et corrigez les vulnérabilités des applications web selon le standard OWASP Top 10.',
                'description_detaillee' => 'XSS, SQL Injection, CSRF, IDOR et toutes les vulnérabilités critiques avec des labs pratiques.',
                'image_url'       => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&q=80',
                'niveau'          => 'AVANCE',
                'duree_estimee'   => '30h',
                'prix'            => 55000,
                'badge'           => 'NEW',
                'rating'          => 4.7,
                'review_count'    => 143,
                'instructor'      => 'Moussa Traoré',
                'instructor_role' => 'Expert Sécurité — Orange Cybersecure',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'cybersecurite',
                'modules' => [
                    [
                        'titre' => 'OWASP Top 10',
                        'icone' => '🌐',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'SQL Injection en profondeur',         'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Cross-Site Scripting (XSS)',          'duree_affichage' => '55 min', 'ordre' => 2, 'quiz' => true],
                            ['titre' => 'CSRF et IDOR',                        'duree_affichage' => '50 min', 'ordre' => 3],
                        ],
                    ],
                ],
            ],

            // ── Intelligence Artificielle (3 formations) ─────────
            [
                'titre'           => 'Intelligence Artificielle — Introduction',
                'description'     => 'Comprenez les fondements de l\'IA, ses applications et son impact sur le monde moderne.',
                'description_detaillee' => 'Histoire de l\'IA, algorithmes de base, machine learning supervisé et non supervisé, et cas d\'usage concrets.',
                'image_url'       => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=800&q=80',
                'niveau'          => 'DEBUTANT',
                'duree_estimee'   => '18h',
                'prix'            => 0,
                'badge'           => 'FREE',
                'rating'          => 4.7,
                'review_count'    => 407,
                'instructor'      => 'Dr. Koffi Mensah',
                'instructor_role' => 'Chercheur IA — Université de Lomé',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'ia',
                'modules' => [
                    [
                        'titre' => 'Fondements de l\'IA',
                        'icone' => '🧠',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Histoire et définitions de l\'IA',    'duree_affichage' => '35 min', 'ordre' => 1],
                            ['titre' => 'Types d\'apprentissage automatique',   'duree_affichage' => '45 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Algorithmes Classiques',
                        'icone' => '📐',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'K-Nearest Neighbors & K-Means',      'duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'SVM et réseaux de neurones simples',  'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Apprentissage Profond & Réseaux de Neurones',
                'description'     => 'Construisez des modèles de deep learning avec TensorFlow et PyTorch pour résoudre des problèmes complexes.',
                'description_detaillee' => 'CNN, RNN, LSTM, Transformers, Transfer Learning et déploiement de modèles en production.',
                'image_url'       => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=800&q=80',
                'niveau'          => 'AVANCE',
                'duree_estimee'   => '40h',
                'prix'            => 59000,
                'badge'           => 'BESTSELLER',
                'rating'          => 4.9,
                'review_count'    => 634,
                'instructor'      => 'Dr. Koffi Mensah',
                'instructor_role' => 'Chercheur IA — Université de Lomé',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'ia',
                'modules' => [
                    [
                        'titre' => 'Réseaux de Neurones Convolutifs',
                        'icone' => '👁️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Architecture CNN',                    'duree_affichage' => '65 min', 'ordre' => 1],
                            ['titre' => 'Transfer Learning avec ResNet',       'duree_affichage' => '70 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'NLP & Transformers',
                        'icone' => '💬',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Embeddings et attention',             'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Fine-tuning de BERT',                 'duree_affichage' => '75 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'IA Générative & Ingénierie des Prompts',
                'description'     => 'Maîtrisez les LLMs, ChatGPT, Midjourney et construisez vos propres applications IA génératives.',
                'description_detaillee' => 'Prompt engineering avancé, RAG, LangChain, agents IA et intégration dans des produits réels.',
                'image_url'       => 'https://images.unsplash.com/photo-1684262562975-814b2d4ac3ae?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '25h',
                'prix'            => 45000,
                'badge'           => 'NEW',
                'rating'          => 4.8,
                'review_count'    => 289,
                'instructor'      => 'Aïcha Diallo',
                'instructor_role' => 'AI Product Manager — Dakar Tech Hub',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'ia',
                'modules' => [
                    [
                        'titre' => 'Prompt Engineering',
                        'icone' => '✍️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Techniques de prompting avancé',      'duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'Chain-of-Thought et few-shot',        'duree_affichage' => '45 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Applications avec LangChain',
                        'icone' => '🔗',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Agents et outils LangChain',          'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'RAG — Retrieval Augmented Generation','duree_affichage' => '65 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],

            // ── Management des Systèmes d\'Information (3 formations) ──
            [
                'titre'           => 'Management des Systèmes d\'Information',
                'description'     => 'Pilotez les SI d\'entreprise : gouvernance, stratégie numérique et alignement métier-IT.',
                'description_detaillee' => 'COBIT, ITIL, gestion de projet IT, urbanisation du SI et conduite du changement numérique.',
                'image_url'       => 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '30h',
                'prix'            => 49000,
                'badge'           => '',
                'rating'          => 4.5,
                'review_count'    => 176,
                'instructor'      => 'Jean-Paul Etou',
                'instructor_role' => 'DSI — Groupe Bolloré Africa',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'msi',
                'modules' => [
                    [
                        'titre' => 'Gouvernance du SI',
                        'icone' => '🏛️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Cadres COBIT et ITIL',                'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Alignement stratégique IT-Métier',    'duree_affichage' => '50 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Urbanisation et Architecture SI',
                        'icone' => '🗺️',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Cartographie du SI',                  'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Schéma directeur informatique',       'duree_affichage' => '55 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Gestion de Projet IT & Méthodes Agiles',
                'description'     => 'Gérez vos projets informatiques avec Scrum, Kanban et les meilleures pratiques du secteur.',
                'description_detaillee' => 'Planification, gestion des risques, Scrum Master, Product Owner et outils de collaboration.',
                'image_url'       => 'https://images.unsplash.com/photo-1507925921958-8a62f3d1a50d?w=800&q=80',
                'niveau'          => 'DEBUTANT',
                'duree_estimee'   => '22h',
                'prix'            => 35000,
                'badge'           => 'BESTSELLER',
                'rating'          => 4.6,
                'review_count'    => 342,
                'instructor'      => 'Jean-Paul Etou',
                'instructor_role' => 'DSI — Groupe Bolloré Africa',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'msi',
                'modules' => [
                    [
                        'titre' => 'Méthodes Agiles',
                        'icone' => '🔄',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Scrum : rôles et cérémonies',         'duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'Kanban et flux de travail',           'duree_affichage' => '40 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Outils de Gestion de Projet',
                        'icone' => '🛠️',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Jira et Confluence',                  'duree_affichage' => '45 min', 'ordre' => 1],
                            ['titre' => 'Gestion des risques projet',          'duree_affichage' => '50 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'ERP & Transformation Digitale',
                'description'     => 'Implémentez et gérez des ERP (SAP, Odoo) et pilotez la transformation numérique de votre organisation.',
                'description_detaillee' => 'Analyse des besoins, paramétrage ERP, conduite du changement et KPIs de la transformation digitale.',
                'image_url'       => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&q=80',
                'niveau'          => 'AVANCE',
                'duree_estimee'   => '35h',
                'prix'            => 65000,
                'badge'           => '',
                'rating'          => 4.4,
                'review_count'    => 112,
                'instructor'      => 'Mariam Ouédraogo',
                'instructor_role' => 'Consultante ERP — Deloitte Afrique',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'msi',
                'modules' => [
                    [
                        'titre' => 'ERP et Systèmes Intégrés',
                        'icone' => '🏭',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Introduction à SAP et Odoo',          'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Paramétrage et modules fonctionnels', 'duree_affichage' => '70 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Conduite du Changement',
                        'icone' => '🔀',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Modèle ADKAR',                        'duree_affichage' => '45 min', 'ordre' => 1],
                            ['titre' => 'Communication et formation des équipes','duree_affichage' => '50 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],

            // ── DevOps (4 formations) ─────────────────────────────
            [
                'titre'           => 'DevOps — Les Fondamentaux',
                'description'     => 'Comprenez la culture DevOps, les outils essentiels et les pratiques CI/CD pour livrer plus vite.',
                'description_detaillee' => 'Git avancé, pipelines CI/CD, conteneurisation avec Docker et introduction à Kubernetes.',
                'image_url'       => 'https://images.unsplash.com/photo-1618401471353-b98afee0b2eb?w=800&q=80',
                'niveau'          => 'DEBUTANT',
                'duree_estimee'   => '25h',
                'prix'            => 0,
                'badge'           => 'FREE',
                'rating'          => 4.7,
                'review_count'    => 498,
                'instructor'      => 'Seydou Coulibaly',
                'instructor_role' => 'DevOps Engineer — MTN Group',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'devops',
                'modules' => [
                    [
                        'titre' => 'Culture DevOps & Git',
                        'icone' => '🌿',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Principes DevOps et CI/CD',           'duree_affichage' => '40 min', 'ordre' => 1],
                            ['titre' => 'Git avancé : branches et rebases',    'duree_affichage' => '55 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Docker & Conteneurisation',
                        'icone' => '🐳',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Créer et gérer des conteneurs',       'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'Docker Compose',                      'duree_affichage' => '50 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Kubernetes & Orchestration de Conteneurs',
                'description'     => 'Déployez et gérez des applications conteneurisées à grande échelle avec Kubernetes.',
                'description_detaillee' => 'Pods, services, deployments, Helm charts, monitoring avec Prometheus/Grafana.',
                'image_url'       => 'https://images.unsplash.com/photo-1667372393119-3d4c48d07fc9?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '32h',
                'prix'            => 49000,
                'badge'           => 'BESTSELLER',
                'rating'          => 4.8,
                'review_count'    => 367,
                'instructor'      => 'Seydou Coulibaly',
                'instructor_role' => 'DevOps Engineer — MTN Group',
                'est_publiee'     => true,
                'est_featured'    => true,
                'categorie_slug'  => 'devops',
                'modules' => [
                    [
                        'titre' => 'Architecture Kubernetes',
                        'icone' => '☸️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Pods, Services et Deployments',       'duree_affichage' => '65 min', 'ordre' => 1],
                            ['titre' => 'Ingress et Load Balancing',           'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Helm & Monitoring',
                        'icone' => '📊',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Helm Charts',                         'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Prometheus & Grafana',                'duree_affichage' => '70 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Infrastructure en tant que Code avec Terraform',
                'description'     => 'Provisionnez et gérez votre infrastructure cloud en code avec Terraform et Ansible.',
                'description_detaillee' => 'AWS/GCP avec Terraform, Ansible pour la configuration, et GitOps avec ArgoCD.',
                'image_url'       => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800&q=80',
                'niveau'          => 'INTERMEDIAIRE',
                'duree_estimee'   => '28h',
                'prix'            => 45000,
                'badge'           => '',
                'rating'          => 4.6,
                'review_count'    => 221,
                'instructor'      => 'Fatou Seck',
                'instructor_role' => 'Cloud Engineer — Sonatel',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'devops',
                'modules' => [
                    [
                        'titre' => 'Terraform',
                        'icone' => '🏗️',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Providers et ressources Terraform',   'duree_affichage' => '60 min', 'ordre' => 1],
                            ['titre' => 'State management et modules',         'duree_affichage' => '55 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'Ansible & GitOps',
                        'icone' => '📜',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'Playbooks Ansible',                   'duree_affichage' => '50 min', 'ordre' => 1],
                            ['titre' => 'GitOps avec ArgoCD',                  'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
            [
                'titre'           => 'Intégration et Déploiement Continu avec GitHub Actions & Jenkins',
                'description'     => 'Automatisez vos pipelines de livraison logicielle du commit au déploiement en production.',
                'description_detaillee' => 'GitHub Actions, Jenkins, tests automatisés, sécurité dans le pipeline (DevSecOps) et déploiements blue-green.',
                'image_url'       => 'https://images.unsplash.com/photo-1556075798-4825dfaaf498?w=800&q=80',
                'niveau'          => 'AVANCE',
                'duree_estimee'   => '30h',
                'prix'            => 55000,
                'badge'           => 'NEW',
                'rating'          => 4.7,
                'review_count'    => 184,
                'instructor'      => 'Seydou Coulibaly',
                'instructor_role' => 'DevOps Engineer — MTN Group',
                'est_publiee'     => true,
                'est_featured'    => false,
                'categorie_slug'  => 'devops',
                'modules' => [
                    [
                        'titre' => 'GitHub Actions',
                        'icone' => '⚡',
                        'ordre' => 1,
                        'lecons' => [
                            ['titre' => 'Workflows et jobs',                   'duree_affichage' => '55 min', 'ordre' => 1],
                            ['titre' => 'Tests automatisés dans le pipeline',  'duree_affichage' => '60 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                    [
                        'titre' => 'DevSecOps',
                        'icone' => '🔐',
                        'ordre' => 2,
                        'lecons' => [
                            ['titre' => 'SAST & DAST dans le CI',              'duree_affichage' => '65 min', 'ordre' => 1],
                            ['titre' => 'Déploiements Blue-Green & Canary',    'duree_affichage' => '70 min', 'ordre' => 2, 'quiz' => true],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($formations as $formationData) {
            $modulesData   = $formationData['modules'];
            $categorieSlug = $formationData['categorie_slug'];
            unset($formationData['modules'], $formationData['categorie_slug']);

            $formation = $this->make(Formation::class, 'formation', array_merge($formationData, [
                'categorie_id' => $cats[$categorieSlug]->id,
            ]));

            $this->command->info("✅ Formation créée : {$formation->titre}");

            // Tracker le dernier quiz de cette formation pour le marquer comme final
            $lastQuiz = null;

            foreach ($modulesData as $moduleData) {
                $leconsData = $moduleData['lecons'];
                unset($moduleData['lecons']);

                $module = $this->make(Module::class, 'module', array_merge($moduleData, [
                    'formation_id' => $formation->id,
                ]));

                foreach ($leconsData as $leconData) {
                    $hasQuiz = $leconData['quiz'] ?? false;
                    unset($leconData['quiz']);

                    $lecon = $this->make(Lecon::class, 'lecon', array_merge($leconData, [
                        'module_id'     => $module->id,
                        'contenu_texte' => "Contenu de la leçon : {$leconData['titre']}.\n\nCe module couvre les concepts fondamentaux et pratiques nécessaires à la maîtrise du sujet.",
                        'status'        => 'published',
                    ]));

                    if ($hasQuiz) {
                        $quiz = $this->make(Quiz::class, 'quiz', [
                            'lecon_id'      => $lecon->id,
                            'titre'         => "Quiz — {$lecon->titre}",
                            'score_minimal' => 70,
                            'est_final'     => false, // Sera mis à true pour le dernier
                        ]);
                        $lastQuiz = $quiz; // Garder référence vers le dernier quiz

                        $questionsData = [
                            [
                                'texte'    => "Quelle est la notion principale abordée dans \"{$lecon->titre}\" ?",
                                'type'     => 'QCM',
                                'reponses' => [
                                    ['texte' => 'La gestion de la mémoire',           'est_correcte' => false],
                                    ['texte' => 'Les concepts fondamentaux du cours',  'est_correcte' => true],
                                    ['texte' => 'La compilation du code',              'est_correcte' => false],
                                    ['texte' => 'La gestion des erreurs',              'est_correcte' => false],
                                ],
                            ],
                            [
                                'texte'    => 'Laquelle de ces affirmations est correcte concernant ce module ?',
                                'type'     => 'QCM',
                                'reponses' => [
                                    ['texte' => 'Il faut toujours tester son code',            'est_correcte' => true],
                                    ['texte' => 'Les tests sont optionnels en production',      'est_correcte' => false],
                                    ['texte' => 'La documentation n\'est pas nécessaire',       'est_correcte' => false],
                                    ['texte' => 'Le code s\'optimise toujours tout seul',       'est_correcte' => false],
                                ],
                            ],
                            [
                                'texte'    => 'Ce module est uniquement théorique, sans application pratique.',
                                'type'     => 'VRAI_FAUX',
                                'reponses' => [
                                    ['texte' => 'Vrai', 'est_correcte' => false],
                                    ['texte' => 'Faux', 'est_correcte' => true],
                                ],
                            ],
                        ];

                        foreach ($questionsData as $qData) {
                            $reponsesData = $qData['reponses'];
                            unset($qData['reponses']);

                            $question = $this->make(Question::class, 'question', array_merge($qData, [
                                'quiz_id' => $quiz->id,
                            ]));

                            foreach ($reponsesData as $rData) {
                                $this->make(Reponse::class, 'reponse', array_merge($rData, [
                                    'question_id' => $question->id,
                                ]));
                            }
                        }
                    }
                }
            }

            // Marquer le dernier quiz de cette formation comme étant le quiz final
            if ($lastQuiz) {
                $lastQuiz->update(['est_final' => true]);
                $this->command->info("   🎯 Quiz final marqué pour : {$formation->titre}");
            }
        }

        $this->command->info("\n🎉 Seeder terminé : 4 formations, modules, leçons et quiz créés !");
    }
}
