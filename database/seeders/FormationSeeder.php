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
            ['nom' => 'Marketing Digital',   'slug' => 'marketing',   'icone' => '📱', 'couleur' => '#b45309'],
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
        ];

        foreach ($formations as $formationData) {
            $modulesData   = $formationData['modules'];
            $categorieSlug = $formationData['categorie_slug'];
            unset($formationData['modules'], $formationData['categorie_slug']);

            $formation = $this->make(Formation::class, 'formation', array_merge($formationData, [
                'categorie_id' => $cats[$categorieSlug]->id,
            ]));

            $this->command->info("✅ Formation créée : {$formation->titre}");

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
                        ]);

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
        }

        $this->command->info("\n🎉 Seeder terminé : 4 formations, modules, leçons et quiz créés !");
    }
}
