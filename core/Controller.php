<?php

class Controller
{
protected $globalCompanyInfo;
    
public function __construct()
{
    require_once __DIR__ . '/../models/CompanyInfo.php';
        $companyModel = new CompanyInfo();
        $this->globalCompanyInfo = $companyModel->getAll()[0];
       // echo $companyModel->getAll()[0];
}



public function view($path, $data = [],$layout = 'admin')
    {
        $data['companyInfo'] = $this->globalCompanyInfo;
       ob_start(); // ابدأي التخزين المؤقت أولاً
    
    if (!empty($data)) {
        extract($data); // فكي البيانات داخل الـ Buffer
    }
      

        require_once __DIR__ . "/../views/$path.php";
        $content = ob_get_clean();
        require __DIR__ . "/../views/layouts/$layout.php";

    }


    public function redirect($url)
    {
        header("Location: " . BASE_URL . ltrim($url, '/'));
        exit;
    }
    protected function uploadImages($files,$subfolder,$imageModel,$id)
    {
         $uploadDir =__DIR__ .  '/../uploads/' . $subfolder . '/'; // make sure this directory exists and is writable
            if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0777, true);
        }
            if(!empty($files['name'][0])) {
            // every image have a temporary name in the server and we can access it using $_FILES['images']['tmp_name']
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {
                //here we get a extension of the image from the original name like jpg, png...etc
                $ext = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);
                
                $newName = $subfolder . '_' . $id . '_' . uniqid() . '.' . $ext;
                // move the image from the temporary location to our uploads folder with the new name
                if (!move_uploaded_file($tmp, $uploadDir . $newName)) {
                    throw new Exception("Failed to upload image");
                } else{
                        // if the upload is successful we will save the image path in the database with the associated project id
                        // the image path will be like this : uploads/projects/project_1_5f2c9d8e7a.jpg
                        // so we can easily retrieve it later to display it in the views
                        $image_path = $subfolder . '/' . $newName;
                        $imageModel->create($id, $image_path);
                }

               
            }
        }
    }
    protected function uploadImage($files,$subfolder)
    {
         $uploadDir = __DIR__ . '/../uploads/' . $subfolder . '/'; 
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    

    if (!empty($files['name'])) {
        $ext = pathinfo($files['name'], PATHINFO_EXTENSION);
        $imageName = 'emp_' . uniqid() . '.' . $ext;

        
        if (move_uploaded_file($files['tmp_name'], $uploadDir . $imageName)) {
            return $subfolder .'/' . $imageName;
        }
    }
    
   
    }
  
    protected function updateImage($file,$subfolder,$entity)
    {
         $uploadDir = __DIR__  . '/../uploads/' . $subfolder . '/';
        if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        }
        if(!empty($file['name'])) {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $imageName =  $subfolder . '_' . $entity['id'] . '_' . uniqid() . '.' . $ext;
             // if i have a new image i will upload it and delete the old one
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $imageName)) {
                // delete old image
                if (!empty($entity['image'])) {
                    $oldImagePath = __DIR__ . '/../uploads/' . $entity['image'];
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                    
                }
                // update to new image path
                return $subfolder . '/' . $imageName;
            }
        }
         return $entity['image'];
      
    }
    
}