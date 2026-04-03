<?php
require_once __DIR__ . '/../core/Database.php';

class PreviousProject {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $result = $this->conn->query("SELECT * FROM previous_projects ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM previous_projects WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        try{
        $stmt = $this->conn->prepare("INSERT INTO previous_projects (client_name, project_type, start_date, end_date, status, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $data['client_name'],$data['project_type'], $data['start_date'], $data['end_date'], $data['status'], $data['description'] );
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }catch (mysqli_sql_exception $e) {
        //duplicate data error
        throw new Exception($e->getMessage());
    }
    }
    public function count(){
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM previous_projects ");
        $row = $result->fetch_assoc(); 
        return $row['total']; 

    }
    public function getLatest($limit = 5)
{
    $conn = Database::connect();
    $stmt = $conn->prepare("SELECT * FROM previous_projects ORDER BY id DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE previous_projects SET client_name=?, project_type=?, start_date=?, end_date=?, status=?, description=? WHERE id=?");
        $stmt->bind_param("ssssssi", $data['client_name'], $data['project_type'], $data['start_date'], $data['end_date'], $data['status'], $data['description'], $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM previous_projects WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
     public function images($project_id) {
        $stmt = $this->conn->prepare("SELECT * FROM project_images WHERE project_id=?");
        $stmt->bind_param("i", $project_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function getEmployees($project_id) {
    $stmt = $this->conn->prepare("
        SELECT employees.*
        FROM employees
        JOIN works_on ON employees.id = works_on.employee_id
        WHERE works_on.project_id = ?
    ");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
    public function getWithRelations($id) {
        $project = $this->find($id);

        if (!$project) return null;

        
        $project['images'] = $this->images($id);
       $project['employees'] = $this->getEmployees($id);

        

        return $project;
    }

    
}