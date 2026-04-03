<?php
require_once __DIR__ . '/../core/Database.php';

class Employee {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT e.*, GROUP_CONCAT(p.client_name SEPARATOR ', ') as project_names
        FROM employees e
        LEFT JOIN works_on wo ON e.id = wo.employee_id
        LEFT JOIN previous_projects p ON wo.project_id = p.id
        GROUP BY e.id
        ORDER BY e.id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM employees WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function count(){
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM employees ");
        $row = $result->fetch_assoc(); 
        return $row['total']; 

    }

    public function create($data) {
        try{
        $stmt = $this->conn->prepare("INSERT INTO employees (name,  position, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['name'], $data['position'], $data['image']);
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
        $stmt = $this->conn->prepare("UPDATE employees SET name=?,  position=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $data['name'], $data['position'], $data['image'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM employees WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    

   public function getProjects($employee_id) {
    $stmt = $this->conn->prepare("
        SELECT previous_projects.*
        FROM previous_projects
        JOIN works_on ON previous_projects.id = works_on.project_id
        WHERE works_on.employee_id = ?
    ");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
public function getWithRelations($id) {
        $employee = $this->find($id);

        if (!$employee) return null;

        
        $employee['projects'] = $this->getProjects($id);

        

        return $employee;
    }
}