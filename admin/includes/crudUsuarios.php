<?php
require_once "database.php";
require_once "sessions.php";

class Usuarios
{
    public function login($email, $password)
    {
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM usuarios WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res ? $res->fetch_assoc() : null;
        $db->closeConnection($conn);

        if ($user && hash('sha256', $password) === $user['password']) {
            $ses = new Sessions();
            $ses->crearSesion($user);
            $this->registrarLogin($user);
            return true;
        }
        return false;
    }

    public function showUsuarios()
    {
        $db = new Connection();
        $conn = $db->getConnection();
        $res = $conn->query("SELECT id_usuario,nombre,email,rol FROM usuarios");
        $db->closeConnection($conn);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById(int $id_usuario): ?array
    {
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT id_usuario, nombre, email, rol FROM usuarios WHERE id_usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $db->closeConnection($conn);
        return $row;
    }

    public function addUsuario(string $nombre, string $email, string $passwordPlano, string $rol): bool
    {
        $db = new Connection();
        $conn = $db->getConnection();

        // Comprobar email único
        $sql = "SELECT 1 FROM usuarios WHERE email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_row()) {
            $db->closeConnection($conn);
            return false;
        }

        $hash = hash('sha256', $passwordPlano);
        $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $email, $hash, $rol);
        $ok = $stmt->execute();
        if (!$ok) {
            die("Error SQL insert usuario: " . $stmt->error);
        }

        $db->closeConnection($conn);
        return true;
    }

    public function updateUsuario(int $id_usuario, string $nombre, string $email, string $passwordPlano, string $rol): bool
    {
        $db = new Connection();
        $conn = $db->getConnection();

        // Validar email único (evito borrar mi propio usuario)
        $sql = "SELECT 1 FROM usuarios WHERE email=? AND id_usuario<>?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $email, $id_usuario);
        $stmt->execute();
        if ($stmt->get_result()->fetch_row()) {
            $db->closeConnection($conn);
            return false;
        }

        if ($passwordPlano !== '') {
            $hash = hash('sha256', $passwordPlano);
            $sql = "UPDATE usuarios SET nombre=?, email=?, password=?, rol=? WHERE id_usuario=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $nombre, $email, $hash, $rol, $id_usuario);
        } else {
            $sql = "UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id_usuario=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $nombre, $email, $rol, $id_usuario);
        }

        $ok = $stmt->execute();
        if (!$ok) {
            die("Error SQL update usuario: " . $stmt->error);
        }

        $db->closeConnection($conn);
        return true;
    }

    public function eliminarUsuario(int $id_usuario): bool
    {
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "DELETE FROM usuarios WHERE id_usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $ok = $stmt->execute();
        if (!$ok) {
            die("Error SQL delete usuario: " . $stmt->error);
        }
        $db->closeConnection($conn);
        return true;
    }

    private function registrarLogin( $user){
        $logDir = __DIR__ . '/../../logs/';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $file = $logDir . 'login.log';
        $fecha = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';

        $linea = sprintf(
            "[%s] Usuario: %s | Email: %s | Rol: %s | IP: %s\n",
            $fecha,
            $user['nombre'],
            $user['email'],
            $user['rol'],
            $ip
        );

        file_put_contents($file, $linea, FILE_APPEND | LOCK_EX);
    }
}
