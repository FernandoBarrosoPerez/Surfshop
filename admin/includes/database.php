<?php
class Connection {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "surfShop";

    public function getConnection() {
        $conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($conn->connect_error) {
            die("Error en la conexion: " . $conn->connect_error);
        }
        $conn->set_charset("utf8mb4");
        return $conn;
    }

    public function closeConnection($conn) {
        $conn->close();
    }
}
