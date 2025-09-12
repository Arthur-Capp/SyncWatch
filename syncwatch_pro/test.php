<?php
// Corrigindo os caminhos para Models e Classes
require_once 'src/Models/Database.php';
require_once 'src/Models/User.php';
require_once 'src/Models/Room.php';
require_once 'src/Models/Auth.php';

echo "<h3>Iniciando Testes...</h3>";

// Testar conexão com banco
$db = Database::getInstance();
echo "Conexão com banco: " . ($db ? "OK" : "FALHA") . "<br>";

// Testar registro de usuário
$testUsername = "test_user_" . uniqid();
try {
    $user = User::register($testUsername, "test_pass");
    echo "Registro de usuário: OK (Usuário: {$user->getUsername()})<br>";
} catch (Exception $e) {
    echo "Registro de usuário FALHOU: " . $e->getMessage() . "<br>";
}

// Testar criação de sala
try {
    // Assume que o usuário com ID 1 existe. Em um teste real, pegaríamos o ID do usuário criado acima.
    $room = Room::create("Sala de Teste", 1);
    echo "Criação de sala: OK (Código: {$room->getCode()})<br>";
} catch (Exception $e) {
    echo "Criação de sala FALHOU: " . $e->getMessage() . "<br>";
}

// Testar autenticação
if (Auth::authenticate($testUsername, "test_pass")) {
    echo "Autenticação: OK<br>";
} else {
    echo "Autenticação: FALHA<br>";
}

echo "<h3>Testes Concluídos.</h3>";