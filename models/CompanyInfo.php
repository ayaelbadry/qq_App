<?php
require_once __DIR__ . '/../core/Database.php';

class CompanyInfo {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        // since we only have one row in the company_info table, we can just fetch the first row 
        //without any WHERE clause
        $result = $this->conn->query("SELECT * FROM company_infos LIMIT 1");
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC); // return all rows as an associative array
        }
        return [];
    }
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM company_infos WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function create($data) {
    try{    
    $stmt = $this->conn->prepare("INSERT INTO company_infos (company_name, vision, mission, established_date, location, email, phone, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssi", $data['company_name'], $data['vision'], $data['mission'], $data['established_date'], $data['location'], $data['email'], $data['phone'], $data['image']);

         if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }catch (mysqli_sql_exception $e) {
        //duplicate data error
        throw new Exception($e->getMessage());
    }
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE company_infos SET company_name=?, vision=?, mission=?, established_date=?, location=?, email=?, phone=?, image=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $data['company_name'], $data['vision'], $data['mission'], $data['established_date'], $data['location'], $data['email'], $data['phone'], $data['image'], $id);
        return $stmt->execute();
    }
}