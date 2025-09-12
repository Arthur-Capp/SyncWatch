<?php
// Ativar exibição detalhada de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Corrigindo os caminhos para os Models
require_once __DIR__ . '/../Models/Auth.php';
require_once __DIR__ . '/../Models/Database.php';

Auth::isLoggedIn();

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método não permitido", 405);
    }

    $requiredFields = ['room_code'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Campo obrigatório faltando: $field", 400);
        }
    }

    if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = $_FILES['video']['error'] ?? 'Arquivo não enviado';
        throw new Exception("Erro no upload do vídeo: $errorMsg", 400);
    }

    $roomCode = $_POST['room_code'];
    $username = Auth::getUser();

    $db = Database::getInstance();
    $stmt = $db->prepare("SELECT r.id, r.owner_id, u.id as user_id 
                          FROM rooms r
                          JOIN users u ON u.username = ?
                          WHERE r.code = ?");
    $stmt->execute([$username, $roomCode]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        throw new Exception("Sala não encontrada", 404);
    }

    if ($data['owner_id'] != $data['user_id']) {
        throw new Exception("Apenas o dono da sala pode enviar vídeos", 403);
    }

    // Define o caminho absoluto para a pasta de uploads dentro de /public
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/syncwatch_pro/public/assets/videos/uploads/';
    
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            throw new Exception("Falha ao criar diretório de upload", 500);
        }
    }

    $originalName = basename($_FILES['video']['name']);
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['mp4', 'mov', 'avi', 'mkv', 'webm'];
    
    if (!in_array($extension, $allowedExtensions)) {
        throw new Exception("Tipo de arquivo inválido. Formatos permitidos: " . implode(', ', $allowedExtensions), 400);
    }

    $filename = uniqid() . '.' . $extension;
    $uploadFile = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES['video']['tmp_name'], $uploadFile)) {
        throw new Exception("Falha ao salvar o vídeo no servidor", 500);
    }

    $stmt = $db->prepare("INSERT INTO videos (filename, original_name, room_id, owner_id) 
                          VALUES (?, ?, ?, ?)");
    $stmt->execute([$filename, $originalName, $data['id'], $data['user_id']]);

    // Retorna a URL relativa à pasta 'public'
    echo json_encode([
        'success' => true,
        'url' => "assets/videos/uploads/" . $filename
    ]);

} catch (Exception $e) {
    http_response_code($e->getCode() ?: 500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'code' => $e->getCode()
    ]);
}
?>