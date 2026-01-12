<?php
class PortfolioModel {
    private $db;
    
    public function __construct() {
        // Simulation de données (normalement depuis une base de données)
    }
    
    public function getProfile() {
        return [
            'name' => 'Perez Elias',
            'title' => 'Développeur',
            'bio' => 'J\'aime la créativité et le code propre. Passionné par le développement web et les nouvelles technologies.',
            'email' => 'eliasperez2006@gmail.com',
            'github' => 'github.com/Wikypanda',
            'linkedin' => 'linkedin.com/in/elias-perez-0a668a265',
            'photo' => 'assets/img/profile.jpg'
        ];
    }    
    
    public function getSkills() {
        return [
            [
                'category' => 'B1.1 – Gestion du patrimoine informatique',
                'items' => ['Inventaire du parc informatique', 'Analyse d\'architecture réseau', 'Documentation technique', 'Mise à jour de services']
            ],
            [
                'category' => 'B1.2 – Support et assistance utilisateur',
                'items' => ['Résolution d\'incidents', 'Diagnostic technique', 'Gestion de tickets ITSM', 'Support utilisateur']
            ],
            [
                'category' => 'B1.3 – Présence en ligne',
                'items' => ['Création de sites web', 'Optimisation SEO', 'Ergonomie et accessibilité', 'Sécurité web']
            ],
            [
                'category' => 'B1.4 – Travail en mode projet',
                'items' => ['Gestion de projets', 'Agile / Scrum', 'Cycle en V', 'Travail en équipe', 'Documentation projet']
            ],
            [
                'category' => 'B1.5 – Mise à disposition de services',
                'items' => ['Déploiement d\'applications', 'Configuration serveur (Apache, MariaDB, PHP)', 'Tests et validation', 'Mise en production']
            ],
            [
                'category' => 'B1.6 – Développement professionnel',
                'items' => ['Veille technologique', 'Auto-formation', 'Certifications (Pix, SecNumAcadémie)', 'Portfolio professionnel']
            ],
            [
                'category' => 'Langages & Technologies',
                'items' => ['MySQL', 'PHP', 'HTML/CSS', 'Java', 'C#', 'REST API', 'Architecture MVC']
            ],
            [
                'category' => 'Outils',
                'items' => ['Git', 'Docker', 'phpMyAdmin', 'GLPI', 'WordPress', 'Apache']
            ]
        ];
    }
    
    public function getProjects() {
        return [
            [
                'id' => 1,
                'title' => 'Site M2L',
                'description' => 'Plateforme de gestion de la ligue Lorraine en architecture MVC.',
                'tech' => ['PHP', 'MySQL', 'CSS'],
                'link' => 'm2lv4/m2lv4/',
                'image' => 'assets/img/project1.jpg',
                'competences' => [
                    'B1.3' => 'Développement d\'un site web pour la présence en ligne de la M2L',
                    'B1.4' => 'Travail en mode projet avec méthodologie structurée',
                    'B1.5' => 'Déploiement d\'une application web en architecture MVC avec base de données MySQL'
                ]
            ],
           
            [
                'id' => 2,
                'title' => 'API Armée',
                'description' => 'API robuste pour la gestion de tournoi esport et tests unitaires.',
                'tech' => ['PHP', 'css/js', 'MySQL'],
                'link' => 'ap_armee\ap-armee-final\accueil.php',
                'image' => 'assets/img/project3.jpg',
                'competences' => [
                    'B1.3' => 'Création d\'une interface web pour la gestion de tournois esport',
                    'B1.4' => 'Gestion de projet avec documentation technique (GUIDE_API)',
                    'B1.5' => 'Mise en place d\'une API REST avec authentification JWT et tests unitaires'
                ]
            ]
        ];
    }
    
    public function getProjectById($id) {
        $projects = $this->getProjects();
        foreach ($projects as $project) {
            if ($project['id'] == $id) {
                return $project;
            }
        }
        return null;
    }
    
    public function getExperience() {
        return [
            [
                'id' => 1,
                'role' => 'Technicien Système et Réseaux',
                'company' => 'Sabena TECHNICS',
                'period' => 'Mai 2025',
                'description' => 'Maintenace du parc informatique et gestion des réseaux internes ainsi que la gestion des tickets incidents',
                'competences' => [
                    'B1.1' => 'Gestion et maintenance du parc informatique de l\'entreprise',
                    'B1.2' => 'Résolution d\'incidents via système de tickets, support utilisateur',
                    'B1.4' => 'Collaboration avec l\'équipe IT pour les projets d\'infrastructure'
                ]
            ],
            [
                'id' => 2,
                'role' => 'Développeur SAP',
                'company' => 'Sabena TECHNICS',
                'period' => 'févier - mars 2026',
                'description' => 'Création de nouvelles fonctionalités dans SAP.',
                'competences' => [
                    'B1.4' => 'Participation au développement de fonctionnalités en mode projet',
                    'B1.5' => 'Développement et mise à disposition de nouvelles fonctionnalités SAP',
                    'B1.6' => 'Développement professionnel : acquisition de compétences SAP'
                ]
            ]
        ];
    }
    
    public function sendContactMessage($name, $email, $message) {
        // Logique d'envoi de message (email, base de données, etc.)
        // Pour cet exemple, on retourne simplement true
        return true;
    }
    
    /**
     * Retourne une matrice de compétences avec les projets et expériences associés
     */
    public function getCompetencesMatrix() {
        $matrix = [
            'B1.1' => [
                'titre' => 'Gestion du patrimoine informatique',
                'experiences' => [],
                'projets' => []
            ],
            'B1.2' => [
                'titre' => 'Support et assistance utilisateur',
                'experiences' => [],
                'projets' => []
            ],
            'B1.3' => [
                'titre' => 'Présence en ligne',
                'experiences' => [],
                'projets' => []
            ],
            'B1.4' => [
                'titre' => 'Travail en mode projet',
                'experiences' => [],
                'projets' => []
            ],
            'B1.5' => [
                'titre' => 'Mise à disposition de services',
                'experiences' => [],
                'projets' => []
            ],
            'B1.6' => [
                'titre' => 'Développement professionnel',
                'experiences' => [],
                'projets' => []
            ]
        ];
        
        // Parcourir les projets
        foreach ($this->getProjects() as $project) {
            if (isset($project['competences'])) {
                foreach ($project['competences'] as $compCode => $description) {
                    $matrix[$compCode]['projets'][] = [
                        'title' => $project['title'],
                        'description' => $description
                    ];
                }
            }
        }
        
        // Parcourir les expériences
        foreach ($this->getExperience() as $exp) {
            if (isset($exp['competences'])) {
                foreach ($exp['competences'] as $compCode => $description) {
                    $matrix[$compCode]['experiences'][] = [
                        'role' => $exp['role'],
                        'company' => $exp['company'],
                        'description' => $description
                    ];
                }
            }
        }
        
        return $matrix;
    }
    
    /**
     * Retourne les compétences utilisées pour un projet spécifique
     */
    public function getCompetencesByProject($projectId) {
        $project = $this->getProjectById($projectId);
        return $project ? ($project['competences'] ?? []) : [];
    }
    
    /**
     * Retourne les compétences développées pour une expérience spécifique
     */
    public function getCompetencesByExperience($experienceId) {
        $experiences = $this->getExperience();
        foreach ($experiences as $exp) {
            if ($exp['id'] == $experienceId) {
                return $exp['competences'] ?? [];
            }
        }
        return [];
    }
}
?>