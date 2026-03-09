<?php
class Database {
    public $conn;
    private $db_file = __DIR__ . '/sistema.sqlite'; 

 public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO("sqlite:" . $this->db_file);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $check = $this->conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='usuarios'");
            if ($check->fetch() === false) {
                $this->inicializarTablas();
            }

        } catch(PDOException $exception) {
            echo "Error crítico de base de datos: " . $exception->getMessage();
        }
        return $this->conn;
    }

    private function inicializarTablas() {
        $sql = "
            CREATE TABLE usuarios (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                correo TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                rol TEXT DEFAULT 'docente'
            );

            CREATE TABLE espacios (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                tipo TEXT NOT NULL,
                area TEXT NOT NULL,
                estado TEXT DEFAULT 'activo'
            );

            CREATE TABLE materias (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                sigla TEXT NOT NULL UNIQUE
            );

            CREATE TABLE solicitudes (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                docente_id INTEGER NOT NULL,
                espacio_id INTEGER NOT NULL,
                materia_id INTEGER NOT NULL,
                fecha_reserva TEXT NOT NULL,
                hora_inicio TEXT NOT NULL,
                hora_fin TEXT NOT NULL,
                estado TEXT DEFAULT 'pendiente',
                FOREIGN KEY (docente_id) REFERENCES usuarios(id),
                FOREIGN KEY (espacio_id) REFERENCES espacios(id),
                FOREIGN KEY (materia_id) REFERENCES materias(id)
            );
        ";
        $this->conn->exec($sql);

        $password_hash = password_hash('123456', PASSWORD_BCRYPT);
        $insert = "
            INSERT INTO usuarios (nombre, correo, password, rol) VALUES 
            ('Admin', 'admin@uds.edu.bo', '$password_hash', 'admin'),
            ('Docente Royer', 'docente@uds.edu.bo', '$password_hash', 'docente');

            INSERT INTO espacios (nombre, tipo, area) VALUES 
            ('Lab de Sistemas', 'laboratorio', 'Ingeniería');

            INSERT INTO materias (nombre, sigla) VALUES 
            ('Programación Web', 'SIS-400');
        ";
        $this->conn->exec($insert);
    }
}

$test = new Database();
$test->getConnection();
?>