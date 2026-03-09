<?php
class User
{
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nombre;
    public $correo;
    public $password;
    public $rol;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function login()
    {
        $query = "SELECT id, nombre, password, rol FROM " . $this->table_name . " WHERE correo = :correo LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && password_verify($this->password, $row['password'])) {
            $this->id = $row['id'];
            $this->nombre = $row['nombre'];
            $this->rol = $row['rol'];
            return true;
        }
        return false;
    }

    public function registrar()
    {
        $query = "INSERT INTO " . $this->table_name . " (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, :rol)";
        $stmt = $this->conn->prepare($query);

        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":rol", $this->rol);

        return $stmt->execute();
    }

    public function obtenerTodos()
    {
        $query = "SELECT id, nombre, correo, rol FROM " . $this->table_name . " ORDER BY rol ASC, nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function obtenerPorId($id)
    {
        $query = "SELECT password FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cambiarPassword($id, $nuevo_password)
    {
        $query = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $password_hash = password_hash($nuevo_password, PASSWORD_BCRYPT);

        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
