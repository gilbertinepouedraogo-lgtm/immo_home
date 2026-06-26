<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/ProprieteModel.php';
require_once dirname(__DIR__) . '/models/UtilisateurModel.php';
require_once dirname(__DIR__) . '/models/VisiteModel.php';

class ManagerController {
    private ProprieteModel   $propModel;
    private UtilisateurModel $userModel;
    private VisiteModel      $visiteModel;

    public function __construct() {
        Auth::requireRole('manager');
        $this->propModel   = new ProprieteModel();
        $this->userModel   = new UtilisateurModel();
        $this->visiteModel = new VisiteModel();
    }

    public function dashboard(): void {
        $stats         = $this->propModel->getStats();
        $statsVisites  = $this->visiteModel->getStatsParMois();
        $utilisateurs  = $this->userModel->getAll();
        require_once dirname(__DIR__) . '/views/manager/dashboard.php';
    }

    /** Gestion utilisateurs */
    public function utilisateurs(): void {
        $utilisateurs = $this->userModel->getAll();
        $agents       = $this->userModel->getByRole('agent');
        $error        = $_GET['erreur'] ?? null;
        $succes       = $_GET['succes'] ?? null;
        require_once dirname(__DIR__) . '/views/manager/utilisateurs.php';
    }

    public function creerUtilisateur(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('manager/utilisateurs?erreur=csrf'); return; }

        $email = trim($_POST['email'] ?? '');
        $role  = $_POST['role'] ?? 'client';
        if (!in_array($role, ['client','bailleur','agent','manager'])) {
            $this->redirect('manager/utilisateurs?erreur=role_invalide'); return;
        }
        if ($this->userModel->emailExists($email)) {
            $this->redirect('manager/utilisateurs?erreur=email_existe'); return;
        }

        $password = $_POST['password'] ?? 'ImmoHome2025!';
        $this->userModel->create([
            'nom'          => trim($_POST['nom'] ?? ''),
            'prenom'       => trim($_POST['prenom'] ?? ''),
            'email'        => $email,
            'telephone'    => trim($_POST['telephone'] ?? ''),
            'mot_de_passe' => Auth::hashPassword($password),
            'role'         => $role,
        ]);
        $this->redirect('manager/utilisateurs?succes=utilisateur_cree');
    }

    public function supprimerUtilisateur(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('manager/utilisateurs?erreur=csrf'); return; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id && $id !== Auth::id()) {
            $this->userModel->delete($id);
        }
        $this->redirect('manager/utilisateurs?succes=utilisateur_supprime');
    }

    public function modifierStatutUtilisateur(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('manager/utilisateurs?erreur=csrf'); return; }
        $id     = (int)($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        if ($id && in_array($statut, ['actif','inactif','suspendu'])) {
            $this->userModel->update($id, ['statut' => $statut]);
        }
        $this->redirect('manager/utilisateurs?succes=statut_modifie');
    }

    /** Affectation client-agent */
    public function affectations(): void {
        $clients = $this->userModel->getByRole('client');
        $agents  = $this->userModel->getByRole('agent');
        require_once dirname(__DIR__) . '/views/manager/affectations.php';
    }

    public function affecter(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('manager/affectations?erreur=csrf'); return; }
        $clientId = (int)($_POST['client_id'] ?? 0);
        $agentId  = (int)($_POST['agent_id'] ?? 0);
        if ($clientId && $agentId) {
            $this->userModel->affecter($clientId, $agentId, Auth::id());
        }
        $this->redirect('manager/affectations?succes=affectation_faite');
    }

    /** Gestion annonces */
    public function annonces(): void {
        $annonces = $this->propModel->getTout();
        require_once dirname(__DIR__) . '/views/manager/annonces.php';
    }

    public function retirerAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('manager/annonces?erreur=csrf'); return; }
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->propModel->update($id, ['statut' => 'retiree']);
        }
        $this->redirect('manager/annonces?succes=annonce_retiree');
    }

    private function redirect(string $path): void {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
