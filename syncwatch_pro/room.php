<?php
require_once 'src/Models/Auth.php';
require_once 'src/Models/Database.php';
require_once 'src/Models/Room.php';
require_once 'src/Models/User.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

$roomCode = $_GET['code'] ?? null;
if (!$roomCode) {
    header('Location: /syncwatch_pro/perfil.php');
    exit();
}

$db = Database::getInstance();
$stmt = $db->prepare("SELECT r.*, u_owner.username as owner_username
                      FROM rooms r
                      JOIN users u_owner ON r.owner_id = u_owner.id
                      WHERE r.code = ?");
$stmt->execute([$roomCode]);
$roomData = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$roomData) {
    die("Sala não encontrada!");
}

$room = new Room(
    $roomData['id'],
    $roomData['name'],
    $roomData['code'],
    $roomData['owner_id']
);

$currentUser = Auth::getUser();
$isOwner = false;

$stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$currentUser]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);

if ($userData && $userData['id'] == $room->getOwnerId()) {
    $isOwner = true;
}

// Obter histórico de mensagens
$stmt = $db->prepare("SELECT u.username, m.message
                      FROM messages m
                      JOIN users u ON u.id = m.user_id
                      WHERE m.room_id = ?
                      ORDER BY m.sent_at ASC
                      LIMIT 50");
$stmt->execute([$roomData['id']]);
$chatHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

$wsServer = "localhost:3000";

// Chama a visão para renderizar a página
require 'src/Views/room.view.php';