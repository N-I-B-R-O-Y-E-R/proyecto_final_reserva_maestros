<?php
interface IGestionAcademica {
    public function obtenerEspacios();
    public function agregarEspacio($nombre, $tipo, $area);
}



class Space implements IGestionAcademica {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerEspacios() {
        return $this->conn->query("SELECT * FROM espacios ORDER BY tipo, nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMaterias() {
        return $this->conn->query("SELECT * FROM materias ORDER BY sigla")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarEspacio($nombre, $tipo, $area) {
        $query = "INSERT INTO espacios (nombre, tipo, area) VALUES (:nombre, :tipo, :area)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':area', $area);
        return $stmt->execute();
    }

    public function cambiarEstadoEspacio($id, $nuevo_estado) {
        $query = "UPDATE espacios SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':estado', $nuevo_estado);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function agregarMateria($nombre, $sigla) {
        $query = "INSERT INTO materias (nombre, sigla) VALUES (:nombre, :sigla)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':sigla', $sigla);
        return $stmt->execute();
    }

    public function editarMateria($id, $nombre, $sigla) {
        $query = "UPDATE materias SET nombre = :nombre, sigla = :sigla WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':sigla', $sigla);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function eliminarMateria($id) {
        $query = "DELETE FROM materias WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>