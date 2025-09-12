<?php
require_once 'Database.php';

class Auth {
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function isLoggedIn() {
        self::startSession();
        return isset($_SESSION['user']);
    }

    public static function login($username) {
        self::startSession();
        $_SESSION['user'] = $username;
    }

    public static function logout() {
        self::startSession();
        session_unset();
        session_destroy();
    }

    public static function getUser() {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }

    public static function authenticate($username, $password) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            self::login($username);
            return true;
        }
        return false;
    }
}
?>