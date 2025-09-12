<?php
require_once 'src/Models/Auth.php';
require_once 'src/Models/Database.php';

if (!Auth::isLoggedIn()) {
    header('Location: /syncwatch_pro/public/login.html');
    exit();
}

$username = Auth::getUser();

// Decide qual página carregar: 'dashboard' ou 'settings'
$page = $_GET['page'] ?? 'dashboard';

// Carrega dados que podem ser necessários em ambas as páginas
$db = Database::getInstance();
$stmt = $db->prepare("SELECT r.id, r.name, r.code
                      FROM rooms r
                      JOIN users u ON u.username = ?
                      WHERE r.owner_id = u.id
                      ORDER BY r.created_at DESC
                      LIMIT 5");
$stmt->execute([$username]);
$recentRooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Carrega o layout principal, que por sua vez carregará o conteúdo certo
require 'src/Views/perfil.view.php';