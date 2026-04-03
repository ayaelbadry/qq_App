<?php
require_once __DIR__ . '/../core/Database.php';

class Work {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function assignEmployeeToProject($employee_id, $project_id) {
        $stmt = $this->conn->prepare("INSERT INTO works_on (employee_id, project_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $employee_id, $project_id);
        return $stmt->execute();
    }
    // This function is used to remove an employee from a project, 
    //it can be used in the project edit page to unassign employees from the project
    public function removeEmployeeFromProject($employee_id, $project_id) {
        $stmt = $this->conn->prepare("
            DELETE FROM works_on
            WHERE employee_id = ? AND project_id = ?
        ");
        $stmt->bind_param("ii", $employee_id, $project_id);
        return $stmt->execute();
    }
    public function sync($project_id, $employee_ids) {
    // remove all existing employee-project links for this project
     $this->conn->query("DELETE FROM works_on WHERE project_id = $project_id");
    $this->conn->query("DELETE FROM works_on WHERE project_id = $project_id");

    // add new links based on the provided employee IDs
    if (!empty($employee_ids)) {
        foreach ($employee_ids as $emp_id) {
            $this->assignEmployeeToProject($emp_id, $project_id);
        }
    }
}

   
}