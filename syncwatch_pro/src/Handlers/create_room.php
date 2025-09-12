<?php
require_once __DIR__ . '/../Models/Auth.php';
require_once __DIR__ . '/../Models/Room.php';
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Database.php';

if (!Auth::isLoggedIn()) {
    // CORRIGIDO: Caminho absoluto
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomName = $_POST['room_name'];
    $username = Auth::getUser();
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        die("Usuário não encontrado!");
    }
    
    $ownerId = $user['id'];
    
    try {
        $room = Room::create($roomName, $ownerId);
        header("Location: /syncwatch_pro/room.php?code=" . $room->getCode());
        exit();
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// CORRIGIDO: Caminho absoluto para o fallback
header('Location: /syncwatch_pro/perfil.php');
exit();
?>