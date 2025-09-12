<?php
require_once __DIR__ . '/../Models/Auth.php';

// Verificar autenticação
if (!Auth::isLoggedIn()) {
    // CORRIGIDO: Caminho absoluto
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

// Obter código da sala
$roomCode = $_GET['room_code'] ?? null;
if (!$roomCode) {
    // CORRIGIDO: Caminho absoluto
    header('Location: /syncwatch_pro/perfil.php');
    exit();
}

// Redirecionar para a sala
header("Location: /syncwatch_pro/room.php?code=$roomCode");
exit();
?>