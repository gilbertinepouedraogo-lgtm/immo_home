<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/ProprieteModel.php';
require_once dirname(__DIR__) . '/models/FavoriModel.php';
require_once dirname(__DIR__) . '/models/VisiteModel.php';
require_once dirname(__DIR__) . '/models/UtilisateurModel.php';

class ClientController {
    private ProprieteModel   $propModel;
    private FavoriModel      $favModel;
    private VisiteModel      $visiteModel;
    private UtilisateurModel $userModel;

    public function __construct() {
        Auth::requireRole('client');
        $this->propModel   = new ProprieteModel();
        $this->favModel    = new FavoriModel();
        $this->visiteModel = new VisiteModel();
        $this->userModel   = new UtilisateurModel();
    }

    public function dashboard(): void {
        $clientId    = Auth::id();
        $favoris     = $this->favModel->getByClient($clientId);
        $visites     = $this->visiteModel->getByClient($clientId);
        $dernieres   = $this->propModel->getDernieres(4);
        require_once dirname(__DIR__) . '/views/client/dashboard.php';
    }

    public function favoris(): void {
        $clientId = Auth::id();
        $favoris  = $this->favModel->getByClient($clientId);
        require_once dirname(__DIR__) . '/views/client/favoris.php';
    }

    public function toggleFavori(): void {
        header('Content-Type: application/json');
        if (!Auth::verifyCsrf()) {
            echo json_encode(['error' => 'csrf']);
            return;
        }
        $proprieteId = (int)($_POST['propriete_id'] ?? 0);
        if (!$proprieteId) {
            echo json_encode(['error' => 'id_invalide']);
            return;
        }
        $added = $this->favModel->toggle(Auth::id(), $proprieteId);
        echo json_encode(['added' => $added]);
    }

    public function visites(): void {
        $clientId = Auth::id();
        $visites  = $this->visiteModel->getByClient($clientId);
        require_once dirname(__DIR__) . '/views/client/visites.php';
    }

    public function demandeVisite(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('client/visites?erreur=csrf'); return; }

        $proprieteId   = (int)($_POST['propriete_id'] ?? 0);
        $dateSouhaitee = $_POST['date_souhaitee'] ?? '';
        $heure         = $_POST['heure_souhaitee'] ?? null;
        $message       = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

        if (!$proprieteId || !$dateSouhaitee) {
            $this->redirect('client/visites?erreur=champs_vides'); return;
        }

        // Trouver l'agent affecté au client
        $agent = $this->userModel->getAgentDuClient(Auth::id());

        $this->visiteModel->create([
            'client_id'      => Auth::id(),
            'propriete_id'   => $proprieteId,
            'agent_id'       => $agent['id'] ?? null,
            'date_souhaitee' => $dateSouhaitee,
            'heure_souhaitee'=> $heure,
            'message'        => $message,
        ]);

        $this->redirect('client/visites?succes=demande_envoyee');
    }

    public function profil(): void {
        $user  = $this->userModel->findById(Auth::id());
        $error = $_GET['erreur'] ?? null;
        $succes= $_GET['succes'] ?? null;
        require_once dirname(__DIR__) . '/views/client/profil.php';
    }

    public function updateProfil(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('client/profil?erreur=csrf'); return; }
        $data = [
            'nom'       => trim($_POST['nom'] ?? ''),
            'prenom'    => trim($_POST['prenom'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
        ];
        $this->userModel->update(Auth::id(), $data);
        $this->redirect('client/profil?succes=maj');
    }

    private function redirect(string $path): void {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
