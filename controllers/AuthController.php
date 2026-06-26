<?php
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/models/UtilisateurModel.php';

class AuthController {
    private UtilisateurModel $model;

    public function __construct() {
        Auth::start();
        $this->model = new UtilisateurModel();
    }

    /** GET /login */
    public function loginForm(): void {
        if (Auth::isLoggedIn()) { $this->redirectByRole(); return; }
        $error = $_GET['erreur'] ?? null;
        require_once dirname(__DIR__) . '/views/auth/login.php';
    }

    /** POST /login */
    public function loginPost(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('login?erreur=csrf'); return; }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            $this->redirect('login?erreur=champs_vides');
            return;
        }

        $user = $this->model->findByEmail($email);
        if (!$user || !Auth::verifyPassword($password, $user['mot_de_passe'])) {
            $this->redirect('login?erreur=identifiants');
            return;
        }
        if ($user['statut'] !== 'actif') {
            $this->redirect('login?erreur=compte_inactif');
            return;
        }

        Auth::login($user);
        $this->redirectByRole();
    }

    /** GET /register */
    public function registerForm(): void {
        if (Auth::isLoggedIn()) { $this->redirectByRole(); return; }
        $error = $_GET['erreur'] ?? null;
        require_once dirname(__DIR__) . '/views/auth/register.php';
    }

    /** POST /register */
    public function registerPost(): void {
        if (!Auth::verifyCsrf()) { $this->redirect('register?erreur=csrf'); return; }

        $nom      = trim($_POST['nom'] ?? '');
        $prenom   = trim($_POST['prenom'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $tel      = trim($_POST['telephone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $role     = $_POST['role'] ?? 'client';

        // Validations
        if (!$nom || !$prenom || !$email || !$password) {
            $this->redirect('register?erreur=champs_vides'); return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirect('register?erreur=email_invalide'); return;
        }
        if ($password !== $confirm) {
            $this->redirect('register?erreur=password_mismatch'); return;
        }
        if (strlen($password) < 8) {
            $this->redirect('register?erreur=password_court'); return;
        }
        if (!in_array($role, ['client', 'bailleur'])) {
            $this->redirect('register?erreur=role_invalide'); return;
        }
        if ($this->model->emailExists($email)) {
            $this->redirect('register?erreur=email_existe'); return;
        }

        $id = $this->model->create([
            'nom'          => $nom,
            'prenom'       => $prenom,
            'email'        => $email,
            'telephone'    => $tel,
            'mot_de_passe' => Auth::hashPassword($password),
            'role'         => $role,
        ]);

        $user = $this->model->findById($id);
        Auth::login($user);
        $this->redirectByRole();
    }

    /** GET /logout */
    public function logout(): void {
        Auth::logout();
        header('Location: ' . BASE_URL . 'login');
        exit;
    }

    private function redirectByRole(): void {
        $routes = [
            'client'   => 'client/dashboard',
            'bailleur' => 'bailleur/dashboard',
            'agent'    => 'agent/dashboard',
            'manager'  => 'manager/dashboard',
        ];
        $role = Auth::role();
        $path = $routes[$role] ?? '';
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    private function redirect(string $path): void {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
