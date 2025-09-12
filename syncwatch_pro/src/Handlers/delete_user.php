<?php
require_once __DIR__ . '/../Models/Auth.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Database.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = Auth::getUser();

    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($userData) {
        $user = new User($userData['id'], $username);
        $user->delete();
        Auth::logout(); // Faz logout após excluir
    }
}

header('Location: /syncwatch_pro/public/index.html');
exit();
?>