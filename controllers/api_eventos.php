<?php
ob_start(); 
session_start();
error_reporting(0); 

require_once '../config/database.php';

$eventos = [];

if(isset($_SESSION['usuario_id'])) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        $mi_id = $_SESSION['usuario_id'];

        $query = "SELECT s.id, s.docente_id, e.nombre as espacio, m.sigla as materia, s.fecha_reserva, s.hora_inicio, s.hora_fin, s.estado 
                  FROM solicitudes s
                  JOIN espacios e ON s.espacio_id = e.id
                  JOIN materias m ON s.materia_id = m.id
                  WHERE s.estado != 'rechazada'";

        $stmt = $db->prepare($query);
        $stmt->execute();
        $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach($reservas as $row) {
            $es_mia = ($row['docente_id'] == $mi_id);

            if ($row['estado'] == 'aprobada') {
                if ($es_mia) {
                    $color = '#198754'; 
                    $titulo = "✅ Tuya: " . $row['sigla'] . " (" . $row['espacio'] . ")";
                    $textColor = '#ffffff';
                } else {
                    $color = '#dc3545'; 
                    $titulo = "❌ Ocupado: " . $row['espacio'];
                    $textColor = '#ffffff';
                }
            } else { 
                if ($es_mia) {
                    $color = '#ffc107'; 
                    $titulo = "⏳ Pendiente: " . $row['sigla'];
                    $textColor = '#000000';
                } else {
                    $color = '#fd7e14'; 
                    $titulo = "⚠️ En trámite: " . $row['espacio'];
                    $textColor = '#ffffff';
                }
            }

            $eventos[] = [
                'id' => $row['id'],
                'title' => $titulo,
                'start' => $row['fecha_reserva'] . 'T' . $row['hora_inicio'],
                'end' => $row['fecha_reserva'] . 'T' . $row['hora_fin'],
                'color' => $color,
                'textColor' => $textColor
            ];
        }
    } catch (Exception $e) {
    }
}

$json_final = json_encode($eventos);

ob_end_clean(); 

header('Content-Type: application/json; charset=utf-8');
echo $json_final;
exit();
?>