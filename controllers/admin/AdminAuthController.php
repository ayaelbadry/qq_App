<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Admin.php';
require_once __DIR__ . '/../../models/CompanyInfo.php';

class AdminAuthController extends Controller
{
    private $admin;
    private $company;


    public function __construct()
    {
        // we can't add Auth::check() here because we can put in problem like "infinite Loop"
       parent::__construct();
       session_start();
         $this->admin = new Admin();
        $this->company = new CompanyInfo();
        
      

    }

    public function login() {
        $companyInfo = $this->company->getAll()[0];
        if (isset($_SESSION['admin'])) {
            $this->view('admin/dashboard',$companyInfo);
        }

        $this->view('admin/auth/login',$companyInfo);
    }

    public function process() {
        $email = $_POST['email'];
        $password = $_POST['password'];
        

        $admin = $this->admin->findByEmail($email);

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin;
            $this->redirect('admin/dashboard',);
        } else {
            $_SESSION['error'] = "Invalid email or password";
            $this->redirect('admin/login');
        }
    }

    public function logout() {
         
        if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = array();
    session_destroy();
        
        $this->redirect('admin/login');
    }
}