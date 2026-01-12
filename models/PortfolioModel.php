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
                'category' => 'Soft Skills',
                'items' => ['Gestion de projets', 'Analyser un besoin client', 'Agile / Scrum', 'Cycle en V', 'Travail en équipe']
            ],
            [
                'category' => 'Langages',
                'items' => ['MySQL', 'PHP', 'HTML/CSS', 'Java', 'C#']
            ],
            [
                'category' => 'Outils',
                'items' => ['Git', 'Docker', 'phpMyAdmin', 'REST API', 'Architecture MVC']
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
                'image' => 'assets/img/project1.jpg'
            ],
           
            [
                'id' => 2,
                'title' => 'API Armée',
                'description' => 'API robuste pour la gestion de tournoi esport et tests unitaires.',
                'tech' => ['PHP', 'css/js', 'MySQL'],
                'link' => 'ap-armee',
                'image' => 'assets/img/project3.jpg'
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
                'description' => 'Maintenace du parc informatique et gestion des réseaux internes ainsi que la gestion des tickets incidents'
            ],
            [
                'id' => 2,
                'role' => 'Développeur SAP',
                'company' => 'Sabena TECHNICS',
                'period' => 'févier - mars 2026',
                'description' => 'Création de nouvelles fonctionalités dans SAP.'
            ]
        ];
    }
    
    public function sendContactMessage($name, $email, $message) {
        // Logique d'envoi de message (email, base de données, etc.)
        // Pour cet exemple, on retourne simplement true
        return true;
    }
}
?>