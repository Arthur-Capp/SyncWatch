<?php
require_once 'src/Models/Auth.php';

Auth::logout();
header('Location: /syncwatch_pro/public/login.html');
exit();
?>