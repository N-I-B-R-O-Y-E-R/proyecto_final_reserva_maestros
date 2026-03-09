<?php
session_start();
require_once '../config/database.php';
require_once '../models/User.php';

if(!isset($_SESSION['usuario_id'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'cambiar_password') {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);

    $id_usuario = $_SESSION['usuario_id'];
    $password_actual = $_POST['password_actual'];
    $nuevo_password = $_POST['nuevo_password'];
    $confirmar_password = $_POST['confirmar_password'];
    
    $ruta_retorno = ($_SESSION['rol'] == 'admin') ? '../views/admin/dashboard.php' : '../views/teacher/profile.php';

    if ($nuevo_password !== $confirmar_password) {
        header("Location: " . $ruta_retorno . "?msg=error_coincidencia");
        exit();
    }

    $datos_usuario = $user->obtenerPorId($id_usuario);
    if (!password_verify($password_actual, $datos_usuario['password'])) {
        header("Location: " . $ruta_retorno . "?msg=error_actual");
        exit();
    }

    if ($user->cambiarPassword($id_usuario, $nuevo_password)) {
        header("Location: " . $ruta_retorno . "?msg=password_actualizado");
    } else {
        header("Location: " . $ruta_retorno . "?msg=error_general");
    }
    exit();
}
?>