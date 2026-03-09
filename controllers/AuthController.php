<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    
    $user = new User($db);
    $user->correo = trim($_POST['correo']);
    $user->password = trim($_POST['password']);

    if ($user->login()) {
        $_SESSION['usuario_id'] = $user->id;
        $_SESSION['nombre'] = $user->nombre;
        $_SESSION['rol'] = $user->rol;
        
        if ($user->rol == 'admin') {
            header("Location: ../views/admin/dashboard.php");
        } else {
            header("Location: ../views/teacher/dashboard.php");
        }
        exit();
    } else {
        header("Location: ../views/auth/login.php?error=1");
        exit();
    }
}
?>