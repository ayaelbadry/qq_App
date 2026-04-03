<?php
require_once __DIR__ . '/../core/Database.php';

class ProjectImage {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function create($project_id, $image) {
        $stmt = $this->conn->prepare("INSERT INTO project_images (project_id, image) VALUES (?, ?)");
        $stmt->bind_param("is", $project_id, $image);
        return $stmt->execute();
    }

    // get all images of a specific project
    public function getByProjectId($project_id) {
        $stmt = $this->conn->prepare("SELECT * FROM project_images WHERE project_id=?");
        $stmt->bind_param("i", $project_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // get a specific image by its id (used for deletion) or for other purposes like showing the image in the product details page
    public function find($id) {
        $stmt = $this->conn->prepare("SELECT * FROM project_images WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM project_images WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}