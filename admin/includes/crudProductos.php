<?php
require_once "database.php";

class Productos{
    public function getPopular($limit = 4){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM productos ORDER BY visitas DESC LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getRecientes($limit = 8){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM productos ORDER BY created_at DESC LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getByCategoria($idCategoria){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT * FROM productos WHERE id_categoria = ? ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idCategoria);
        $stmt->execute();
        $result = $stmt->get_result();
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getNombreCategoria($idCategoria){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT categoria FROM categorias WHERE id_categoria = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idCategoria);
        $stmt->execute();
        $res = $stmt->get_result();
        $db->closeConnection($conn);
        $row = $res ? $res->fetch_assoc() : null;
        return $row ? $row['categoria'] : 'Categoría';
    }

    public function getProductoById($id){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT p.*, c.categoria FROM productos p LEFT JOIN categorias c ON p.id_categoria=c.id_categoria WHERE id_producto=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        if ($row){
            $conn->query("UPDATE productos SET visitas = visitas + 1 WHERE id_producto = " . (int)$id);
        }
        $db->closeConnection($conn);
        return $row;
    }

    public function showProductos(){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "SELECT p.*, c.categoria FROM productos p LEFT JOIN categorias c ON p.id_categoria=c.id_categoria ORDER BY p.created_at DESC";
        $res = $conn->query($sql);
        $db->closeConnection($conn);
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function addProducto($nombre,$descripcion,$precio,$stock,$imagen,$id_categoria){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, id_categoria) VALUES (?,?,?,?,?,?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdisi", $nombre,$descripcion,$precio,$stock,$imagen,$id_categoria);
        $stmt->execute();
        $db->closeConnection($conn);
    }

    public function updateProducto($id,$nombre,$descripcion,$precio,$stock,$imagen,$id_categoria){
        $db = new Connection();
        $conn = $db->getConnection();
        if ($imagen){
            $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=?, id_categoria=? WHERE id_producto=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdisii", $nombre,$descripcion,$precio,$stock,$imagen,$id_categoria,$id);
        } else {
            $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, id_categoria=? WHERE id_producto=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdisi", $nombre,$descripcion,$precio,$stock,$id_categoria,$id);
        }
        $stmt->execute();
        $db->closeConnection($conn);
    }

    public function deleteProducto($id){
        $db = new Connection();
        $conn = $db->getConnection();
        $sql = "DELETE FROM productos WHERE id_producto=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $db->closeConnection($conn);
    }

}
