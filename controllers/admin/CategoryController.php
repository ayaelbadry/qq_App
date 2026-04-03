<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../core/Session.php';
class CategoryController extends Controller
{
    private $category;

    public function __construct()
    {
        parent::__construct();
        Auth::check();
        $this->category = new Category();
    }

    public function index()
    {
        $categories = $this->category->getAll();
        $this->view('admin/categories/index', compact('categories'));
    }

    public function create()
    {
        $this->view('admin/categories/create');
    }

    public function store()
    {
         $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        $data = $_POST;
    }
    try{
    $id = $this->category->create([
        'name' => $data['name'],
        'type' => $data['type']
    ]);

    // if request is ajax
    if (!empty($_SERVER['HTTP_ACCEPT']) && $_SERVER['HTTP_ACCEPT'] == 'application/json') {
        header('Content-Type: application/json');
        echo json_encode([
            'id' => $id,
            'name' => $data['name'],
            'type' => $data['type']
        ]);
        exit;
        
    
    }else {
            $this->redirect('admin/categories');
        }
    }catch (Exception $e) {
        if (!empty($_SERVER['HTTP_ACCEPT']) && $_SERVER['HTTP_ACCEPT'] == 'application/json') {
            http_response_code(400);
            header('Content-Type: application/json');
            echo json_encode(['message' => $e->getMessage()]);
            exit;
        }

        // if the request is not ajax, send error message as query param(in URL) 
        //BY using urlencode to handle spaces and special characters in the message
       
        $errorMsg = urlencode($e->getMessage());
        $this->redirect("admin/categories/create?error=" . $errorMsg);
        //will be appear in url like this : /admin/categories/create?error=this%20category%20already%20exists%21 
        //and in the create view we will check if there is an error query param and display it to the user
    }
    
}
    

    public function edit()
    {
        $id = $_GET['id'];
        $category = $this->category->find($id);

        $this->view('admin/categories/edit', compact('category'));
    }

    public function update()
    {
        $id = $_POST['id'];
        $name = $_POST['name'];

        $this->category->update($id, $name);

        $this->redirect('/admin/categories');
    }

    public function delete()
    {
        $id = $_GET['id'];
        $this->category->delete($id);

        $this->redirect('/admin/categories');
    }
}