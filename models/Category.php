<?php
require_once __DIR__ . '/../core/Database.php';

class Category {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM categories ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function count(){
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM categories ");
        $row = $result->fetch_assoc(); 
        return $row['total']; 

    }

    public function create($data) {
        try{
        $stmt = $this->conn->prepare("INSERT INTO categories (name, type) VALUES (?, ?)");
        $stmt->bind_param("ss", $data['name'], $data['type']);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }catch (mysqli_sql_exception $e) {
        //duplicate data error
        if ($e->getCode() === 1062) {
            throw new Exception("this category already exists!");
        }
        // any other database error
        throw new Exception("error in database " . $e->getMessage());
      }
    }

    public function update($id, $name) {
        $stmt = $this->conn->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->bind_param("si", $name, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Relation: Category has many products
    public function products($category_id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE category_id=?");
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}