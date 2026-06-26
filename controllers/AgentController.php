<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/ProprieteModel.php';
require_once dirname(__DIR__) . '/models/VisiteModel.php';
require_once dirname(__DIR__) . '/models/UtilisateurModel.php';

class AgentController {
    private ProprieteModel   $propModel;
    private VisiteModel      $visiteModel;
    private UtilisateurModel $userModel;

    public function __construct() {
        Auth::requireRole('agent');
        $this->propModel   = new ProprieteModel();
        $this->visiteModel = new VisiteModel();
        $this->userModel   = new UtilisateurModel();
    }

    public function dashboard(): void {
        $annoncesEnAttente = $this->propModel->getEnAttente();
        $visites           = $this->visiteModel->getByAgent(Auth::id());
        $clients           = $this->userModel->getClientsDeAgent(Auth::id());
        require_once dirname(__DIR__) . '/views/agent/dashboard.php';
    }

    public function annonces(): void {
        $enAttente = $this->propModel->getEnAttente();
        $toutes    = $this->propModel->getTout();
        require_once dirname(__DIR__) . '/views/agent/annonces.php';
    }

    public function validerAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('agent/annonces?erreur=csrf'); return; }
        $id = (int)($_POST['id'] ?? 0);
        $this->propModel->update($id, [
            'statut'   => 'publiee',
            'agent_id' => Auth::id(),
        ]);
        $this->redirect('agent/annonces?succes=annonce_validee');
    }

    public function refuserAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('agent/annonces?erreur=csrf'); return; }
        $id    = (int)($_POST['id'] ?? 0);
        $motif = trim($_POST['motif'] ?? '');
        $this->propModel->update($id, [
            'statut'       => 'refusee',
            'motif_refus'  => $motif,
        ]);
        $this->redirect('agent/annonces?succes=annonce_refusee');
    }

    public function visites(): void {
        $visites = $this->visiteModel->getByAgent(Auth::id());
        require_once dirname(__DIR__) . '/views/agent/visites.php';
    }

    public function traiterVisite(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('agent/visites?erreur=csrf'); return; }
        $id     = (int)($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        $motif  = trim($_POST['motif'] ?? '');
        if (in_array($statut, ['validee', 'refusee'])) {
            $this->visiteModel->updateStatut($id, $statut, $motif);
        }
        $this->redirect('agent/visites?succes=visite_traitee');
    }

    public function clients(): void {
        $clients = $this->userModel->getClientsDeAgent(Auth::id());
        require_once dirname(__DIR__) . '/views/agent/clients.php';
    }

    public function ajouterPropriete(): void {
        $error = $_GET['erreur'] ?? null;
        require_once dirname(__DIR__) . '/views/agent/ajouter_propriete.php';
    }

    public function creerPropriete(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('agent/ajouter-propriete?erreur=csrf'); return; }

        $usages = $_POST['usage_bien'] ?? [];
        $proprieteId = $this->propModel->create([
            'bailleur_id'       => Auth::id(), // l'agence = agent
            'titre'             => trim($_POST['titre'] ?? ''),
            'description'       => trim($_POST['description'] ?? ''),
            'type'              => $_POST['type'] ?? '',
            'usage_bien'        => implode(',', $usages),
            'option_bien'       => $_POST['option_bien'] ?? '',
            'zone_geographique' => trim($_POST['zone_geographique'] ?? ''),
            'superficie'        => (float)($_POST['superficie'] ?? 0),
            'prix'              => (float)($_POST['prix'] ?? 0),
            'statut'            => 'publiee', // directement publié par l'agent
        ]);

        if (!empty($_FILES['photos']['name'][0])) {
            $premier = true;
            foreach ($_FILES['photos']['tmp_name'] as $i => $tmpName) {
                if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext = strtolower(pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg','jpeg','png','webp'])) {
                        $filename = 'agence_' . $proprieteId . '_' . uniqid() . '.' . $ext;
                        if (move_uploaded_file($tmpName, UPLOAD_PATH . $filename)) {
                            $this->propModel->addPhoto($proprieteId, 'images/uploads/' . $filename, $premier);
                            $premier = false;
                        }
                    }
                }
            }
        }

        $this->redirect('agent/dashboard?succes=propriete_ajoutee');
    }

    private function redirect(string $path): void {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
