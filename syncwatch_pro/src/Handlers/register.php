<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // --- MUDANÇA 1: Validação de senhas ---
    if ($password !== $confirm_password) {
        // Em vez de die(), mostramos um alerta e voltamos para a página anterior.
        echo "<script>
                alert('As senhas não coincidem!');
                window.history.back();
              </script>";
        exit(); // Usamos exit() para garantir que o script pare aqui.
    }

    // --- MUDANÇA 2: Tratamento de exceção (ex: usuário já existe) ---
    try {
        // Esta parte continua igual: tenta registrar o usuário.
        $user = User::register($username, $password);
        Auth::login($user->getUsername());
        header('Location: /syncwatch_pro/perfil.php');
        exit();

    } catch (Exception $e) {
        // Em vez de die(), capturamos a mensagem de erro e a exibimos em um alerta.
        $errorMessage = $e->getMessage();
        echo "<script>
                alert('Erro ao registrar: " . addslashes($errorMessage) . "');
                window.history.back();
              </script>";
        exit();
    }
}
?>