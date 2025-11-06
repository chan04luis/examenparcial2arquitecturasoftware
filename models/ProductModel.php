<?php
require_once "config/Database.php";

class ProductModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM productos ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO productos (nombre, precio, categoria, stock) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['nombre'], $data['precio'], $data['categoria'], $data['stock']
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE productos SET nombre=?, precio=?, categoria=?, stock=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data['nombre'], $data['precio'], $data['categoria'], $data['stock'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM productos WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function existsByName($nombre, $excludeId = null) {
        $sql = "SELECT id FROM productos WHERE nombre=?".($excludeId ? " AND id<>?" : "");
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($excludeId ? [$nombre, $excludeId] : [$nombre]);
        return $stmt->fetch() ? true : false;
    }
}
