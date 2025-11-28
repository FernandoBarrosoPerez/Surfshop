<?php
require_once "database.php";

class Categorias{
    public function showCategorias(){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM categorias ORDER BY categoria";
        $result = $conn->query($sql);
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById($id){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM categorias WHERE id_categoria=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $db->closeConnection($conn);
        return $res ? $res->fetch_assoc() : null;
    }

    public function addCategoria($nombre){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "INSERT INTO categorias (categoria) VALUES (?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $nombre);
        $stmt->execute();
        $db->closeConnection($conn);
    }

    public function updateCategoria($id, $nombre){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "UPDATE categorias SET categoria=? WHERE id_categoria=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $nombre, $id);
        $stmt->execute();
        $db->closeConnection($conn);
    }

    public function eliminarCategoria($id){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "DELETE FROM categorias WHERE id_categoria=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $db->closeConnection($conn);
    }
}
