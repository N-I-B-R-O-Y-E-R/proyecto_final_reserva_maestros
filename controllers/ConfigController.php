<?php
session_start();
require_once '../config/database.php';
require_once '../models/Space.php';

if(!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 'admin') {
    die("Acceso denegado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $database = new Database();
    $db = $database->getConnection();
    $spaceModel = new Space($db);

    if ($_POST['action'] == 'add_espacio') {
        if ($spaceModel->agregarEspacio($_POST['nombre'], $_POST['tipo'], $_POST['area'])) {
            header("Location: ../views/admin/config.php?msg=espacio_creado");
        }
    } 
    elseif ($_POST['action'] == 'toggle_estado') {
        $nuevo_estado = ($_POST['estado_actual'] == 'activo') ? 'mantenimiento' : 'activo';
        if ($spaceModel->cambiarEstadoEspacio($_POST['espacio_id'], $nuevo_estado)) {
            header("Location: ../views/admin/config.php?msg=estado_actualizado");
        }
    }
    elseif ($_POST['action'] == 'add_materia') {
        if ($spaceModel->agregarMateria($_POST['nombre'], $_POST['sigla'])) {
            header("Location: ../views/admin/config.php?msg=materia_creada");
        }
    }
    elseif ($_POST['action'] == 'edit_materia') {
        try {
            if ($spaceModel->editarMateria($_POST['materia_id'], $_POST['nombre'], $_POST['sigla'])) {
                header("Location: ../views/admin/config.php?msg=materia_editada");
            } else {
                header("Location: ../views/admin/config.php?msg=error");
            }
        } catch(PDOException $e) {
            die("<h2 style='color:red;'>ERROR AL EDITAR: " . $e->getMessage() . "</h2>");
        }
    }
    elseif ($_POST['action'] == 'delete_materia') {
        try {
            if ($spaceModel->eliminarMateria($_POST['materia_id'])) {
                header("Location: ../views/admin/config.php?msg=materia_eliminada");
            } else {
                header("Location: ../views/admin/config.php?msg=error");
            }
        } catch (PDOException $e) {
            die("<h2 style='color:red;'>ERROR AL ELIMINAR: " . $e->getMessage() . "</h2>");
        }
    }
    
    exit();
}
?>