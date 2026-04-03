<?php
require_once __DIR__ . '/../core/Database.php';

class ProductImage {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function create($product_id, $image) {
        $stmt = $this->conn->prepare("INSERT INTO product_images (product_id, image) VALUES (?, ?)");
        $stmt->bind_param("is", $product_id, $image);
        return $stmt->execute();
    }

    // get all images of a specific product
    public function getByProductId($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM product_images WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // get a specific image by its id (used for deletion) or for other purposes like showing the image in the product details page
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM product_images WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM product_images WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}