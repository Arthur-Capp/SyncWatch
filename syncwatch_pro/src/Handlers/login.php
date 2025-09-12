<?php
require_once __DIR__ . '/../Models/Auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if (Auth::authenticate($username, $password)) {
        // Redirecionamento em caso de SUCESSO
        header('Location: /syncwatch_pro/perfil.php');
        exit();
    } else {
        // Redirecionamento em caso de FALHA
        echo "<script>
                alert('Usuário ou senha incorretos!');
                window.location.href = '/syncwatch_pro/public/login.html';
              </script>";
    }
}