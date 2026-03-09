<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'registrar') {
    $database = new Database();
    $db = $database->getConnection();
    
    $user = new User($db);
    $user->nombre = trim($_POST['nombre']);
    $user->correo = trim($_POST['correo']);
    $user->password = trim($_POST['password']);
    $user->rol = $_POST['rol'];

    try {
        if ($user->registrar()) {
            header("Location: ../views/admin/users.php?msg=usuario_creado");
        } else {
            header("Location: ../views/admin/users.php?msg=error");
        }
    } catch (PDOException $e) {
        header("Location: ../views/admin/users.php?msg=correo_duplicado");
    }
    exit();
}
?>