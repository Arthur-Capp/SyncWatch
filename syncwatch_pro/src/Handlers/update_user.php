<?php
require_once __DIR__ . '/../Models/Auth.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Database.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentUsername = Auth::getUser();
    $newUsername = $_POST['username'];
    $newPassword = $_POST['password'];

    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$currentUsername]);
    $userData = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($userData) {
        $user = new User($userData['id'], $currentUsername);
        $user->update($newUsername, $newPassword);
        
        // Atualiza o nome de usuário na sessão
        Auth::login($newUsername);
    }
}

header('Location: /syncwatch_pro/perfil.php');
exit();
?>