<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/ProprieteModel.php';
require_once dirname(__DIR__) . '/models/UtilisateurModel.php';

class BailleurController {
    private ProprieteModel   $propModel;
    private UtilisateurModel $userModel;

    public function __construct() {
        Auth::requireRole('bailleur');
        $this->propModel = new ProprieteModel();
        $this->userModel = new UtilisateurModel();
    }

    public function dashboard(): void {
        $annonces = $this->propModel->getByBailleur(Auth::id());
        require_once dirname(__DIR__) . '/views/bailleur/dashboard.php';
    }

    public function annonces(): void {
        $annonces = $this->propModel->getByBailleur(Auth::id());
        require_once dirname(__DIR__) . '/views/bailleur/annonces.php';
    }

    public function nouvelleAnnonce(): void {
        $error = $_GET['erreur'] ?? null;
        require_once dirname(__DIR__) . '/views/bailleur/nouvelle_annonce.php';
    }

    public function creerAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('bailleur/nouvelle-annonce?erreur=csrf'); return; }

        $titre       = trim($_POST['titre'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $type        = $_POST['type'] ?? '';
        $usages      = $_POST['usage_bien'] ?? [];
        $option      = $_POST['option_bien'] ?? '';
        $zone        = trim($_POST['zone_geographique'] ?? '');
        $superficie  = (float)($_POST['superficie'] ?? 0);
        $prix        = (float)($_POST['prix'] ?? 0);

        if (!$titre || !$type || empty($usages) || !$option || !$zone || !$prix) {
            $this->redirect('bailleur/nouvelle-annonce?erreur=champs_vides'); return;
        }

        $proprieteId = $this->propModel->create([
            'bailleur_id'        => Auth::id(),
            'titre'              => $titre,
            'description'        => $description,
            'type'               => $type,
            'usage_bien'         => implode(',', $usages),
            'option_bien'        => $option,
            'zone_geographique'  => $zone,
            'superficie'         => $superficie,
            'prix'               => $prix,
            'statut'             => 'en_attente',
        ]);

        // Upload photo(s)
        if (!empty($_FILES['photos']['name'][0])) {
            $premier = true;
            foreach ($_FILES['photos']['tmp_name'] as $i => $tmpName) {
                if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_OK) {
                    $ext      = strtolower(pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION));
                    $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
                    if (in_array($ext, $allowed)) {
                        $filename = 'prop_' . $proprieteId . '_' . uniqid() . '.' . $ext;
                        $dest     = UPLOAD_PATH . $filename;
                        if (move_uploaded_file($tmpName, $dest)) {
                            $this->propModel->addPhoto($proprieteId, 'images/uploads/' . $filename, $premier);
                            $premier = false;
                        }
                    }
                }
            }
        }

        $this->redirect('bailleur/annonces?succes=annonce_creee');
    }

    public function modifierAnnonce(): void {
        $id = (int)($_GET['id'] ?? 0);
        $annonce = $this->propModel->findById($id);
        if (!$annonce || $annonce['bailleur_id'] !== Auth::id()) {
            $this->redirect('bailleur/annonces?erreur=acces_refuse'); return;
        }
        require_once dirname(__DIR__) . '/views/bailleur/modifier_annonce.php';
    }

    public function updateAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('bailleur/annonces?erreur=csrf'); return; }

        $id      = (int)($_POST['id'] ?? 0);
        $annonce = $this->propModel->findById($id);
        if (!$annonce || $annonce['bailleur_id'] !== Auth::id()) {
            $this->redirect('bailleur/annonces?erreur=acces_refuse'); return;
        }

        $usages = $_POST['usage_bien'] ?? [];
        $this->propModel->update($id, [
            'titre'             => trim($_POST['titre'] ?? ''),
            'description'       => trim($_POST['description'] ?? ''),
            'type'              => $_POST['type'] ?? $annonce['type'],
            'usage_bien'        => implode(',', $usages),
            'option_bien'       => $_POST['option_bien'] ?? $annonce['option_bien'],
            'zone_geographique' => trim($_POST['zone_geographique'] ?? ''),
            'superficie'        => (float)($_POST['superficie'] ?? 0),
            'prix'              => (float)($_POST['prix'] ?? 0),
            'statut'            => 'en_attente', // revalidation après modif
        ]);

        $this->redirect('bailleur/annonces?succes=annonce_modifiee');
    }

    public function supprimerAnnonce(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('bailleur/annonces?erreur=csrf'); return; }
        $id      = (int)($_POST['id'] ?? 0);
        $annonce = $this->propModel->findById($id);
        if ($annonce && $annonce['bailleur_id'] === Auth::id()) {
            $this->propModel->delete($id);
        }
        $this->redirect('bailleur/annonces?succes=annonce_supprimee');
    }

    public function profil(): void {
        $user  = $this->userModel->findById(Auth::id());
        $error = $_GET['erreur'] ?? null;
        $succes= $_GET['succes'] ?? null;
        require_once dirname(__DIR__) . '/views/bailleur/profil.php';
    }

    public function updateProfil(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('bailleur/profil?erreur=csrf'); return; }
        $data = [
            'nom'       => trim($_POST['nom'] ?? ''),
            'prenom'    => trim($_POST['prenom'] ?? ''),
            'telephone' => trim($_POST['telephone'] ?? ''),
        ];
        $this->userModel->update(Auth::id(), $data);
        $this->redirect('bailleur/profil?succes=maj');
    }

    private function redirect(string $path): void {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
