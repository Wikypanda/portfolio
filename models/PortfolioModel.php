<?php
require_once 'lib/RSSFeedParser.php';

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
                'title' => 'Site dynamique M2L',
                'type' => 'academique',
                'description' => 'Plateforme de gestion de la ligue Lorraine en architecture MVC.',
                'tech' => ['PHP', 'MySQL', 'CSS'],
                'link' => 'projets/m2lv4/m2lv4/',
                'image' => 'assets/img/profile.jpg',
                'competences' => [
                    'B1.3' => 'Développement d\'un site web pour la présence en ligne de la M2L',
                    'B1.4' => 'Travail en mode projet avec méthodologie structurée',
                    'B1.5' => 'Déploiement d\'une application web en architecture MVC avec base de données MySQL'
                ]
            ],
           
            [
                'id' => 2,
                'title' => 'API Armée',
                'type' => 'academique',
                'description' => 'API robuste pour la gestion de tournoi esport et tests unitaires.',
                'tech' => ['PHP', 'css/js', 'MySQL'],
                'link' => 'projets/ap_armee\ap-armee-final\accueil.php',
                'image' => 'assets/img/logo-Aparmee.png',
                'competences' => [
                    'B1.3' => 'Création d\'une interface web pour la gestion de tournois esport',
                    'B1.4' => 'Gestion de projet avec documentation technique (GUIDE_API)',
                    'B1.5' => 'Mise en place d\'une API REST avec authentification JWT et tests unitaires'
                ]
            ],
            [
                'id' => 3,
                'title' => 'Site statique M2L',
                'type' => 'academique',
                'description' => 'Site web statique pour la présentation de services.',
                'tech' => ['HTML', 'CSS'],
                'link' => 'projets/Site_statique/index.html',
                'image' => 'assets/img/project3.jpg',
                'competences' => [
                    'B1.3' => 'Création d\'une interface web pour la gestion de tournois esport',
                    'B1.4' => 'Travail en équipe ainsi que gestion de projet',
                    'B1.5' => 'Test de validation et mise en production'
                ]
            ],
            [
                'id' => 4,
                'title' => 'Tuiles SAP Fiori SAPUI5',
                'type' => 'professionnel',
                'description' => 'Développement de tuiles et interfaces SAP S4/HANA avec CDS Views, List Reports et Analytics Views en architecture Fiori.',
                'tech' => ['SAP S/4HANA', 'SAPUI5', 'CDS Views', 'Fiori', 'OData'],
                'link' => 'projets/sap_fiori/gallery.php',
                'image' => 'assets/img/project4.jpg',
                'competences' => [
                    'B1.4' => 'Participation au développement de fonctionnalités en mode projet',
                    'B1.5' => 'Développement et mise à disposition de nouvelles fonctionnalités SAP',
                    'B1.6' => 'Développement professionnel : acquisition de compétences SAP et Fiori'
                ]
            ]
            
        ];
    }
    
    public function getProjectsByType() {
        $projects = $this->getProjects();
        $grouped = [
            'professionnel' => [],
            'academique' => []
        ];
        
        foreach ($projects as $project) {
            $type = isset($project['type']) ? $project['type'] : 'academique';
            if (!isset($grouped[$type])) {
                $grouped[$type] = [];
            }
            $grouped[$type][] = $project;
        }
        
        return $grouped;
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
                'description' => 'Maintenace du parc informatique et gestion des réseaux internes ainsi que la gestion des tickets incidents.',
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
                'description' => 'Développement de tuiles sur SAP S4/HANA en verion fiori (CDS Views pour créer des list report, analytics view et overview).',
                'competences' => [
                    'B1.4' => 'Participation au développement de fonctionnalités en mode projet',
                    'B1.5' => 'Développement et mise à disposition de nouvelles fonctionnalités SAP', 
                    'B1.6' => 'Développement professionnel : acquisition de compétences SAP'
                ]
                ],
        ];
    }
    
    public function sendContactMessage($name, $email, $message) {
        // Charger la configuration
        if (!defined('CONTACT_EMAIL')) {
            require_once __DIR__ . '/../config/contact.php';
        }
        
        // Validation de l'email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
        // Validation du nom et du message
        if (empty($name) || empty($message)) {
            return false;
        }
        
        // En-têtes de l'email
        $to = CONTACT_EMAIL;
        $subject = 'Nouveau message de contact de ' . $name;
        $headers = "From: " . $email . "\r\n";
        $headers .= "Reply-To: " . $email . "\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        // Corps du message HTML
        $body = "<html><body>";
        $body .= "<h2>Nouveau message de contact</h2>";
        $body .= "<p><strong>Nom :</strong> " . htmlspecialchars($name) . "</p>";
        $body .= "<p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>";
        $body .= "<p><strong>Message :</strong></p>";
        $body .= "<p>" . nl2br(htmlspecialchars($message)) . "</p>";
        $body .= "</body></html>";
        
        // Tentative d'envoi d'email (supprime les erreurs avec @)
        $emailSent = false;
        if (function_exists('mail') && ini_get('SMTP')) {
            @$emailSent = mail($to, $subject, $body, $headers);
        }
        
        // Log du message en fichier (pour debug et trace)
        $this->logContactMessage($name, $email, $message, $emailSent);
        
        // Retourner true si logging réussi
        return true;
    }
    
    /**
     * Enregistre les messages de contact dans un fichier log
     */
    private function logContactMessage($name, $email, $message, $emailSent) {
        $logDir = __DIR__ . '/../cache/contact_logs';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        
        $logFile = $logDir . '/messages_' . date('Y-m-d') . '.txt';
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "\n" . str_repeat('=', 60) . "\n";
        $logEntry .= "[$timestamp] Message de: $name\n";
        $logEntry .= "Email: $email\n";
        $logEntry .= "Email envoyé: " . ($emailSent ? 'OUI' : 'NON (mode local)') . "\n";
        $logEntry .= "Message:\n$message\n";
        $logEntry .= str_repeat('=', 60);
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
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
                        'type' => $project['type'] ?? 'academique',
                        'description' => $description,
                        'projectDescription' => $project['description'],
                        'tech' => $project['tech'] ?? [],
                        'link' => $project['link'] ?? null,
                        'competenceCode' => $compCode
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
                        'description' => $description,
                        'experienceDescription' => $exp['description'],
                        'period' => $exp['period'] ?? null,
                        'competenceCode' => $compCode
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
    
    /**
     * Retourne les détails complets d'une compétence avec projets et expériences
     * @param string $competenceCode Code de la compétence (ex: B1.3)
     * @return array Détails de la compétence
     */
    public function getCompetenceDetails($competenceCode) {
        $matrix = $this->getCompetencesMatrix();
        
        if (!isset($matrix[$competenceCode])) {
            return [
                'code' => $competenceCode,
                'titre' => 'Compétence non trouvée',
                'description' => 'Cette compétence n\'existe pas dans le portefeuille.',
                'projets' => [],
                'experiences' => [],
                'mastery_level' => 0
            ];
        }
        
        $competence = $matrix[$competenceCode];
        
        // Ajouter les descriptions des compétences
        $descriptions = [
            'B1.1' => 'Gestion du patrimoine informatique - Inventorier, analyser et documenter l\'architecture informatique',
            'B1.2' => 'Support et assistance utilisateur - Résoudre les incidents et assister les utilisateurs',
            'B1.3' => 'Présence en ligne - Créer et maintenir une présence professionnelle sur le web',
            'B1.4' => 'Travail en mode projet - Participer à des projets en utilisant des méthodologies structurées',
            'B1.5' => 'Mise à disposition de services - Déployer et mettre en production des applications',
            'B1.6' => 'Développement professionnel - Développer ses compétences et rester à jour techniquement'
        ];
        
        // Niveaux de maîtrise pour chaque compétence (en pourcentage)
        $mastery_levels = [
            'B1.1' => 75,
            'B1.2' => 80,
            'B1.3' => 90,
            'B1.4' => 85,
            'B1.5' => 70,
            'B1.6' => 88
        ];
        
        return [
            'code' => $competenceCode,
            'titre' => $competence['titre'],
            'description' => $descriptions[$competenceCode] ?? 'Compétence BTS SIO SLAM',
            'projets' => $competence['projets'],
            'experiences' => $competence['experiences'],
            'mastery_level' => $mastery_levels[$competenceCode] ?? 50
        ];
    }
    
    /**
     * Retourne les données de veille technologique avec pagination
     * @param int $page Numéro de la page (par défaut 1)
     */
    public function getTechWatch($page = 1) {
        $parser = new RSSFeedParser();
        $all_articles = $parser->getArticles(100); // Charger tous les articles
        
        // Configuration de la pagination
        $articles_per_page = 5;
        $total_articles = count($all_articles);
        $total_pages = ceil($total_articles / $articles_per_page);
        
        // Valider le numéro de page
        $page = max(1, min($page, max(1, $total_pages)));
        
        // Calculer l'offset
        $offset = ($page - 1) * $articles_per_page;
        
        // Récupérer les articles pour cette page
        $page_articles = array_slice($all_articles, $offset, $articles_per_page);
        
        return [
            'interests' => [
                'AI', 'Machine Learning', 'Automation', 'Intelligence', 
                'Data Analytics', 'Digital Transformation', 'SAP'
            ],
            'articles' => $page_articles,
            'sources' => [
                ['name' => 'SAP Official', 'url' => 'https://www.sap.com'],
                ['name' => 'SAP Community', 'url' => 'https://community.sap.com'],
                ['name' => 'SAP Learning', 'url' => 'https://learning.sap.com']
            ],
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_articles' => $total_articles,
                'articles_per_page' => $articles_per_page,
                'has_prev' => $page > 1,
                'has_next' => $page < $total_pages,
                'prev_page' => $page > 1 ? $page - 1 : null,
                'next_page' => $page < $total_pages ? $page + 1 : null
            ]
        ];
    }
}
?>