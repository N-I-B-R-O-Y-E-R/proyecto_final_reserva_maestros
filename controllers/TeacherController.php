<?php
session_start();
require_once '../config/database.php';
require_once '../models/Reservation.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'docente') {
    header("Location: ../views/auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'solicitar') {
    $database = new Database();
    $db = $database->getConnection();

    $reserva = new Reservation($db);
    $reserva->docente_id = $_SESSION['usuario_id'];
    $reserva->espacio_id = $_POST['espacio_id'];
    $reserva->materia_id = $_POST['materia_id'];
    $reserva->fecha_reserva = $_POST['fecha_reserva'];
    $reserva->hora_inicio = $_POST['hora_inicio'];
    $reserva->hora_fin = $_POST['hora_fin'];

    $fecha_actual = date('Y-m-d');
    if ($reserva->fecha_reserva < $fecha_actual) {
        header("Location: ../views/teacher/dashboard.php?msg=fecha_pasada");
        exit();
    }

    if ($reserva->existeConflicto()) {
        header("Location: ../views/teacher/dashboard.php?msg=conflicto");
        exit();
    }

    if ($reserva->crear()) {
        header("Location: ../views/teacher/dashboard.php?msg=exito");
    } else {
        header("Location: ../views/teacher/dashboard.php?msg=error");
    }
    exit();
}
?>