<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    header("Location: ../views/auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'cambiar_estado') {
    $database = new Database();
    $db = $database->getConnection();

    $solicitud_id = $_POST['solicitud_id'];
    $nuevo_estado = $_POST['nuevo_estado']; 

    $query = "UPDATE solicitudes SET estado = :estado WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':estado', $nuevo_estado);
    $stmt->bindParam(':id', $solicitud_id);

    if ($stmt->execute()) {
        header("Location: ../views/admin/dashboard.php?msg=exito");
    } else {
        header("Location: ../views/admin/dashboard.php?msg=error");
    }
    exit();
}
?>