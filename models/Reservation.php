<?php
class Reservation {
    private $conn;
    private $table_name = "solicitudes";

    public $docente_id;
    public $espacio_id;
    public $materia_id;
    public $fecha_reserva;
    public $hora_inicio;
    public $hora_fin;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function existeConflicto() {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE espacio_id = :espacio_id 
                  AND fecha_reserva = :fecha_reserva 
                  AND estado != 'rechazada' 
                  AND (hora_inicio < :hora_fin AND hora_fin > :hora_inicio)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":espacio_id", $this->espacio_id);
        $stmt->bindParam(":fecha_reserva", $this->fecha_reserva);
        $stmt->bindParam(":hora_inicio", $this->hora_inicio);
        $stmt->bindParam(":hora_fin", $this->hora_fin);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (docente_id, espacio_id, materia_id, fecha_reserva, hora_inicio, hora_fin, estado) 
                  VALUES (:docente_id, :espacio_id, :materia_id, :fecha_reserva, :hora_inicio, :hora_fin, 'pendiente')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":docente_id", $this->docente_id);
        $stmt->bindParam(":espacio_id", $this->espacio_id);
        $stmt->bindParam(":materia_id", $this->materia_id);
        $stmt->bindParam(":fecha_reserva", $this->fecha_reserva);
        $stmt->bindParam(":hora_inicio", $this->hora_inicio);
        $stmt->bindParam(":hora_fin", $this->hora_fin);

        return $stmt->execute();
    }

    public function obtenerPorDocente($docente_id) {
        $query = "SELECT s.id, e.nombre as espacio, e.tipo, m.sigla as materia, s.fecha_reserva, s.hora_inicio, s.hora_fin, s.estado 
                  FROM " . $this->table_name . " s
                  JOIN espacios e ON s.espacio_id = e.id
                  JOIN materias m ON s.materia_id = m.id
                  WHERE s.docente_id = :docente_id
                  ORDER BY s.fecha_reserva DESC, s.hora_inicio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":docente_id", $docente_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>