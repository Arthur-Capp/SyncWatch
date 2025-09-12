<?php
require_once __DIR__ . '/../Models/Auth.php';
require_once __DIR__ . '/../Models/Room.php';
require_once __DIR__ . '/../Models/Database.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['room_id'];
    
    $room = Room::findById($roomId);
    
    // Verificação de autorização
    $username = Auth::getUser();
    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($room && $user['id'] == $room->getOwnerId()) {
        $room->delete();
    }
}

header('Location: /syncwatch_pro/perfil.php');
exit();
?>