<?php
require_once __DIR__ . '/../core/Database.php';

class Ac {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO ac (product_id, horsepower, energy_rating) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $data['product_id'], $data['horsepower'], $data['energy_rating']);
        return $stmt->execute();
    }

    public function find($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM ac WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($product_id) {
        $stmt = $this->conn->prepare("DELETE FROM ac WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        return $stmt->execute();
    }
}