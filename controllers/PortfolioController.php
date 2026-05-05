<?php
require_once 'models/PortfolioModel.php';

class PortfolioController {
    private $model;
    
    public function __construct() {
        $this->model = new PortfolioModel();
    }
    
    public function index() {
        $section = isset($_GET['section']) ? $_GET['section'] : 'about';
        $tech_watch_page = isset($_GET['tech_page']) ? intval($_GET['tech_page']) : 1;
        
        $data = [
            'section' => $section,
            'profile' => $this->model->getProfile(),
            'skills' => $this->model->getSkills(),
            'projects' => $this->model->getProjects(),
            'experience' => $this->model->getExperience(),
            'tech_watch' => $this->model->getTechWatch($tech_watch_page)
        ];
        
        require_once 'views/portfolio.php';
    }
    
    public function getProjectDetails() {
        header('Content-Type: application/json');
        $projectId = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $project = $this->model->getProjectById($projectId);
        echo json_encode($project);
        exit;
    }
    
    public function getCompetenceDetails() {
        header('Content-Type: application/json');
        $competenceCode = isset($_GET['code']) ? htmlspecialchars($_GET['code']) : '';
        $competence = $this->model->getCompetenceDetails($competenceCode);
        echo json_encode($competence);
        exit;
    }
    
    public function sendContact() {
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
            $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
            $message = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '';
            
            if (!empty($name) && !empty($email) && !empty($message)) {
                $result = $this->model->sendContactMessage($name, $email, $message);
                echo json_encode(['success' => true, 'message' => 'Message reçu avec succès !']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Tous les champs sont requis']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
        }
        exit;
    }
}
?>