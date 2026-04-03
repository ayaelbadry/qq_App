<?php

require_once __DIR__ . '/../core/Database.php';

class Product {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        try{
        $stmt = $this->conn->prepare("INSERT INTO products 
            (name, description, price, brand, inStock, category_id, type)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "ssdssis",
            $data['name'],
            $data['description'],
            $data['price'],
            $data['brand'],
            $data['inStock'],
            $data['category_id'],
            $data['type']
        );
         if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
         }catch (mysqli_sql_exception $e) {
        //duplicate data error
            throw new Exception($e->getMessage());
         }
    }
    public function countAC(){
        $result = $this->conn->query("SELECT SUM(inStock) AS total FROM products WHERE type='AC' ");
        $row = $result->fetch_assoc(); 
        return $row['total']; 

    }
    public function countWaterFilter(){
        $result = $this->conn->query("SELECT SUM(inStock) AS total FROM products WHERE type='WaterFilter' ");
        $row = $result->fetch_assoc(); 
        return $row['total']; 

    }
    public function getLatest($limit = 5)
{
    $conn = Database::connect();
    $stmt = $conn->prepare("SELECT * FROM products ORDER BY id DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE products SET price=?, inStock=? WHERE id=?");
        $stmt->bind_param("dii", $data['price'], $data['inStock'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ================= Relations ================= */

    // product belongs to one category
    public function category($category_id) {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    // product has many images
    public function images($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM product_images WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // product has one ac
    public function ac($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM ac WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    // product has one water filter
    public function waterFilter($product_id) {
        $stmt = $this->conn->prepare("SELECT * FROM water_filters WHERE product_id=?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    // get product with its relations
    public function getWithRelations($id) {
        $product = $this->find($id);

        if (!$product) return null;

        $product['category'] = $this->category($product['category_id']);
        $product['images'] = $this->images($id);

        if ($product['type'] == 'ac') {
            $product['ac'] = $this->ac($id);
        }

        if ($product['type'] == 'water_filter') {
            $product['water_filter'] = $this->waterFilter($id);
        }

        return $product;
    }
}