<?php
require_once '../src/Models/Auth.php';
require_once '../src/Models/Room.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

$roomId = $_GET['id'] ?? null;
if (!$roomId) {
    header('Location: /syncwatch_pro/perfil.php');
    exit();
}

$room = Room::findById($roomId);

if (!$room) {
    die("Sala não encontrada!");
}

// Lógica de autorização: apenas o dono pode editar
$username = Auth::getUser();
$db = Database::getInstance();
$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user['id'] != $room->getOwnerId()) {
    die("Acesso negado. Você não é o dono desta sala.");
}

// Chama a view para renderizar a página
require '../src/Views/edit_room.view.php';
?>