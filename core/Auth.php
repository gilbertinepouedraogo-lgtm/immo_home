<?php
// ============================================================
// IMMO HOME - Gestion Auth & Sessions
// ============================================================

class Auth {

    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_name('IMMOHOME_SESSION');
            session_start();
        }
    }

    public static function login(array $user): void {
        self::start();
        // Sauvegarder le CSRF avant régénération de session
        $csrf = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_nom']   = $user['nom'] . ' ' . $user['prenom'];
        $_SESSION['user_role']  = $user['role'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['csrf_token'] = $csrf;
    }

    public static function logout(): void {
        self::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function isLoggedIn(): bool {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int {
        self::start();
        return $_SESSION['user_id'] ?? null;
    }

    public static function role(): ?string {
        self::start();
        return $_SESSION['user_role'] ?? null;
    }

    public static function nom(): ?string {
        self::start();
        return $_SESSION['user_nom'] ?? null;
    }

    public static function hasRole(string ...$roles): bool {
        return in_array(self::role(), $roles, true);
    }

    /** Redirige si non connecté */
    public static function requireLogin(): void {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . 'login');
            exit;
        }
    }

    /** Redirige si rôle insuffisant */
    public static function requireRole(string ...$roles): void {
        self::requireLogin();
        if (!self::hasRole(...$roles)) {
            header('Location: ' . BASE_URL . '?erreur=acces_refuse');
            exit;
        }
    }

    /** Hash du mot de passe */
    public static function hashPassword(string $password): string {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /** Vérification mot de passe */
    public static function verifyPassword(string $password, string $hash): bool {
        return password_verify($password, $hash);
    }

    /** CSRF token */
    public static function csrfToken(): string {
        self::start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(): bool {
        self::start();
        $token = $_POST['csrf_token'] ?? '';
        $expected = $_SESSION['csrf_token'] ?? '';
        // Si pas de token en session, on le recrée et on accepte quand même
        if (empty($expected)) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            return false;
        }
        return hash_equals($expected, $token);
    }
}
