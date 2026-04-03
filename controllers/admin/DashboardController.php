<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __Dir__ . '/../../core/Session.php';
require_once __DIR__ . '/../../models/CompanyInfo.php';
require_once __Dir__ . '/../../models/PreviousProject.php';
require_once __DIR__ . '/../../models/Employee.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Category.php';


class DashboardController extends Controller{


    private $company;
    private $project;
    private $product;
    
    private $employee;
    private $category;
    public function __construct()
    {
         parent::__construct();
         Auth::check();
        $this->company = new CompanyInfo();
        $this->product = new Product();
        $this->project = new PreviousProject();
        $this->employee = new Employee();
        $this->category = new Category();
         
    }
    public function index(){
        $companyInfo = $this->company->getAll();
        $productAC = $this->product->countAC();
        $productWaterFilter = $this->product->countWaterFilter();
        $getLatestProducts = $this->product->getLatest();
        $projects = $this->project->count();
        $getLatestProjects = $this->project->getLatest();
        $employees = $this->employee->count();
         $categories = $this->category->count();

        $data = [
            //counts
            'companyInfo' => $companyInfo,
            'productACCount' => $productAC,
            'productWaterFilterCount' => $productWaterFilter,
            'projectsCount' => $projects,
            'employeesCount' => $employees,
            'categoriesCount' => $categories,
            //latest
            'getLatestProducts' => $getLatestProducts,
            'getLatestProjects' => $getLatestProjects
        ];


        $this->view('admin/dashboard',$data);
    }
}