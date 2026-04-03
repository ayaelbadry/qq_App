<?php
require_once __DIR__ . '/../core/Database.php';

class WaterFilter {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO water_filters (product_id, number_of_stages) VALUES (?, ?)");
        $stmt->bind_param("ii", $data['product_id'], $data['number_of_stages']);
        return $stmt->execute();
    }

    public function find($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM water_filters WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($product_id) {
        $stmt = $this->conn->prepare("DELETE FROM water_filters WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        return $stmt->execute();
    }
}