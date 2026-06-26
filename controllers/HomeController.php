<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/ProprieteModel.php';

class HomeController {
    private ProprieteModel $model;

    public function __construct() {
        Auth::start();
        $this->model = new ProprieteModel();
    }

    /** GET / - Page d'accueil */
    public function index(): void {
        $filtres   = [
            'type'        => $_GET['type'] ?? '',
            'option_bien' => $_GET['option'] ?? '',
            'usage_bien'  => $_GET['usage'] ?? '',
            'zone'        => $_GET['zone'] ?? '',
        ];
        $proprietes  = $this->model->getPubliees(array_filter($filtres));
        $dernieres   = $this->model->getDernieres(6);

        // Récupère les IDs favoris du client connecté pour pré-cocher les coeurs
        $favorisIds = [];
        if (Auth::hasRole('client')) {
            require_once dirname(__DIR__) . '/models/FavoriModel.php';
            $favModel = new FavoriModel();
            $favorisIds = array_column($favModel->getByClient(Auth::id()), 'id');
        }

        require_once dirname(__DIR__) . '/views/shared/home.php';
    }

    /** GET /propriete/{id} - Fiche détail */
    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        $propriete = $this->model->getDetail($id);
        if (!$propriete || $propriete['statut'] !== 'publiee') {
            http_response_code(404);
            require_once dirname(__DIR__) . '/views/shared/404.php';
            return;
        }

        // Propriétés similaires
        $similaires = $this->model->getPubliees(['type' => $propriete['type']]);
        $similaires = array_filter($similaires, fn($p) => $p['id'] !== $id);
        $similaires = array_slice(array_values($similaires), 0, 3);

        require_once dirname(__DIR__) . '/views/shared/detail.php';
    }
}
