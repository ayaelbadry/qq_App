<?php
require_once __DIR__ .'/../../core/Controller.php';
require_once __DIR__ .'/../../models/Employee.php';
require_once __DIR__ .'/../../models/Work.php';
require_once __DIR__ .'/../../models/PreviousProject.php';
require_once __DIR__ . '/../../core/Session.php';

class EmployeeController extends Controller {
    private $employee;
    private $work_on;
    private $project;

    public function __construct() {
        parent::__construct();
        Auth::check();
        $this->employee = new Employee();
        $this->work_on = new Work();
        $this->project = new PreviousProject();
    }

    public function index() {
        $employees = $this->employee->getAll();
        $this->view('admin/employees/index', ['employees' => $employees]);
    }

    public function create() {
        $this->view('admin/employees/create');
    }  
    public function store() {
        $data = $_POST;
            //dry principle applied to avoid code repetition in uploading image for both create and update methods
        $image_path = $this->uploadImage($_FILES['image'], 'employees');
         $this->employee->create([
            'name' => $data['name'],
            'position' => $data['position'],
            'image' => $image_path // use existing image path if no new image uploaded
        ]);
        $this->redirect('admin/employees');
       
    } 
    public function edit() {
        $id = $_GET['id'];
        $employee = $this->employee->getWithRelations($id);
        $this->view('admin/employees/edit', ['employee' => $employee]);
    }
    public function update() {
        $id = $_POST['id'];
        $employee= $this->employee->find($id);
        $position = $_POST['position']; 
        $image_path = $employee['image']; // default to existing image path
        $employee_name =$_POST['name'];
        //applying DRY principle to avoid code repetition in uploading image for both create and update methods
        $image_path = $this->updateImage($_FILES['image'], 'employees', $employee);
        $this->employee->update($id, [
            'name' => $employee_name,
            'position' => $position,
            'image' => $image_path // use existing image path if no new image uploaded
        ]);
        $this->redirect('admin/employees');

    

    
    }
    public function delete() {
        $id = $_GET['id'];
        $employee = $this->employee->find($id);
        if ($employee && !empty($employee['image'])) {
            $uploadDir = __DIR__ . '/../../uploads/';
            $imagePath = $uploadDir . $employee['image'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $this->employee->delete($id);
        $this->redirect('admin/employees');
    }
   
}
