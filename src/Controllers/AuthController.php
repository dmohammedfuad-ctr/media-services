<?php
/**
 * AuthController.php
 * Package: Control
 *
 * Runs the Log In use case: checks the data, checks the account and starts the session.
 */
class AuthController
{
    private ?User $currentUser = null;
    private string $sessionId = '';

    /** Returns ['success' => bool, 'message' => string, 'role' => string] */
    public function login(string $email, string $password): array
    {
        $email = trim($email);

        // Alternative flow 1: empty fields
        if ($email === '' || $password === '') {
            return ['success' => false, 'message' => 'Email and password are required'];
        }

        // Alternative flow 2: unknown email or wrong password (same message for both)
        $user = User::findByEmail($email);
        if ($user === null || !$user->verifyPassword($password)) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        // Alternative flow 3: disabled account
        if (!$user->isActive()) {
            return ['success' => false, 'message' => 'This account is inactive'];
        }

        $this->startSession($user);
        return ['success' => true, 'message' => '', 'role' => $user->getRole()];
    }

    /** Stores the user id and the role in the session. */
    public function startSession(User $user): void
    {
        session_regenerate_id(true);   // new session id after login (security)
        $_SESSION['user_id']       = $user->getUserId();
        $_SESSION['role']          = $user->getRole();
        $_SESSION['full_name']     = $user->getFullName();
        $_SESSION['last_activity'] = time();
        $this->currentUser = $user;
        $this->sessionId   = session_id();
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    /** True when a session exists and it was used in the last 30 minutes. */
    public function isLoggedIn(): bool
    {
        if (!isset($_SESSION['user_id'])) {
            return false;
        }
        if (time() - ($_SESSION['last_activity'] ?? 0) > 1800) {
            $this->logout();
            return false;
        }
        $_SESSION['last_activity'] = time();
        return true;
    }

    public function hasRole(string $role): bool
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    /** The home page of each role. */
    public static function homeFor(string $role): string
    {
        return match ($role) {
            'Client'     => 'client_home.php',
            'Specialist' => 'specialist_home.php',
            'Manager'    => 'manager_home.php',
            default      => 'login.php',
        };
    }
}