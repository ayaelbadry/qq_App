<?php 
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/CompanyInfo.php';
require_once __DIR__ . '/../../core/Session.php';
class CompanyController extends Controller {
    private $companyInfo;

    public function __construct() {
        parent::__construct();
        Auth::check();
        $this->companyInfo = new CompanyInfo();
    }
    public function index() {
        $data = $this->companyInfo->getAll();
    $companyInfo = (!empty($data)) ? $data[0] : null;
        $this->view('admin/company_info/index', ['companyInfo' => $companyInfo]);
    }
    public function create(){
        $this->view('admin/company_info/create');
    }
    public function edit() {
        $data = $this->companyInfo->getAll();
       $info = (!empty($data)) ? $data[0] : null;

    if (!$info) {
        $this->redirect('admin/company-info/create');
        return;
    }
        $this->view('admin/company_info/edit', ['companyInfo' => $info]);
    }
    public function store() {
        $data = $_POST;
        $image_path = $this->uploadImage($_FILES['image'], 'company_infos');
        $this->companyInfo->create([
            'company_name' => $data['company_name'],
            'vision' => $data['vision'],
            'mission' => $data['mission'],
            'established_date' => $data['established_date'],
            'location' => $data['location'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'image' => $image_path
        ]);

        $this->view('admin/company_info');
    }
    public function update() {
        $data = $_POST;
        $id = $data['id'] ?? null;
        if (!$id) {
        die("Error: ID is missing in the request.");
    }
        $companyInfo = $this->companyInfo->find($id);
        $image_path = $this->updateImage($_FILES['image'], 'company_infos', $companyInfo);
        $this->companyInfo->update($id, [
            'company_name' => $data['company_name'],
            'vision' => $data['vision'],
            'mission' => $data['mission'],
            'established_date' => $data['established_date'],
            'location' => $data['location'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'image' => $image_path
        ]);

        $this->redirect('admin/company-info');
    }


}