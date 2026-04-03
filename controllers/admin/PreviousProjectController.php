<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/PreviousProject.php';
require_once __DIR__ . '/../../models/Employee.php';
require_once __DIR__ . '/../../models/Work.php';
require_once __DIR__ . '/../../models/ProjectImage.php';
require_once __DIR__ . '/../../core/Session.php';

class PreviousProjectController extends Controller {
    private $project;
    private $employee;
    private $work_on;
    private $image;

    public function __construct() {
        parent::__construct();
        Auth::check();
        $this->project = new PreviousProject();
        $this->employee = new Employee();
        $this->work_on = new Work();
        $this->image = new ProjectImage();
    }

    public function index() {
        $projects = $this->project->getAll();
        foreach ($projects as &$p) {
            $p['employees'] = $this->project->getEmployees($p['id']);
        }
        $this->view('admin/projects/index', ['projects' => $projects]);
    }

    public function create() {
        $getAllEmployees = $this->employee->getAll();
        $this->view('admin/projects/create', ['getAllEmployees' => $getAllEmployees]);
    }

    public function store() {
        $data = $_POST;
        $connect = Database::connect();
        
       
        $connect->begin_transaction();
        try {
            $project_id = $this->project->create($data); 

        if (!$project_id) {
            throw new Exception("Failed to create project");
        }
            $project_id = $this->project->create([
                'client_name' => $data['client_name'],
                'project_type' => $data['project_type'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'],
                'description' => $data['description']
            ]);
             if (isset($data['employee_ids'])) {
            foreach ($data['employee_ids'] as $emp_id) {
                $this->work_on->assignEmployeeToProject($emp_id, $project_id);
                }
            }
            //applying Dry Principle to avoid code repetition in uploading images for both create and update methods
            
          $this->uploadImages($_FILES['images'], 'projects', $this->image, $project_id);
           
            $connect->commit();
        } catch (Exception $e) {
            $connect->rollback();
            echo "Error: " . $e->getMessage();
            return;
        }
        
        $this->redirect('admin/projects');
    }
    public function edit() {
        $id = $_GET['id'];
        $project = $this->project->getWithRelations($id);
        $this->view('admin/projects/edit', ['project' => $project]);
    }
    public function update() {
        $id = $_POST['id'];
        $data = $_POST;
        $connect = Database::connect();
        
        $connect->begin_transaction();
        try {
            $this->project->update($id, [
                'client_name' => $data['client_name'],
                'project_type' => $data['project_type'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => $data['status'],
                'description' => $data['description']
             ]);
             
             if (isset($data['employee_ids'])) {
                // First, remove existing assignments
                $this->work_on->removeEmployeeFromProject( $data['employee_ids'],$id);
                if(!empty($data['employee_ids'])) {
                    foreach ($data['employee_ids'] as $emp_id) {
                        $this->work_on->assignEmployeeToProject($emp_id, $id);
                    }
                }
                
                // Then, add new assignments
                foreach ($data['employee_ids'] as $emp_id) {
                    $this->work_on->assignEmployeeToProject($emp_id, $id);
                }
            }
            //dry principle for uploading images in both create and update methods
            $this->uploadImages($_FILES['images'], 'projects', $this->image, $id);
            
            
            $connect->commit();
        } catch (Exception $e) {
            $connect->rollback();
            echo "Error: " . $e->getMessage();
            return;
        }
        
        $this->redirect('admin/projects');
}
    public function delete() {
        $id = $_GET['id'];
        $image = $this->image->getByProjectId($id);
        if($image) {
            foreach ($image as $img) {
                if (file_exists(__DIR__ . '/../../uploads/' . $img['path'])) {
                    unlink(__DIR__ . '/../../uploads/' . $img['path']);
                }
            }
        }
        $this->project->delete($id);
        $this->redirect('/admin/projects');
    }
     public function deleteImage()
    {
        $id = $_GET['id'];
        $img = $this->image->find($id);

        if ($img) {
            $path = __DIR__ . '/../../uploads/' . $img['image'];
            if (file_exists($path)) {
                unlink($path);
            }
            $this->image->delete($id);
        }
        // redirect back to the edit page of the product after deleting the image
       $this->redirect('admin/projects/edit?id=' . $img['project_id']);
    }
}