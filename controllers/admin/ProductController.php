<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../models/ProductImage.php';
require_once __DIR__ . '/../../models/Ac.php';
require_once __DIR__ . '/../../models/WaterFilter.php';
require_once __DIR__ . '/../../core/Session.php';

class ProductController extends Controller
{
    private $product;
    private $category;
    private $image;
    private $ac;
    private $filter;

    public function __construct()
    {
        parent::__construct();
        Auth::check();
        $this->product = new Product();
        $this->category = new Category();
        $this->image = new ProductImage();
        $this->ac = new Ac();
        $this->filter = new WaterFilter();
    }

    public function index()
    {
        $products = $this->product->getAll();

        foreach ($products as &$p) {
            $p['category'] = $this->product->category($p['category_id']);
            $p['images'] = $this->product->images($p['id']);
        }

        $this->view('admin/products/index', compact('products'));
    }

    public function create()
    {
        $categories = $this->category->getAll();
        $this->view('admin/products/create', compact('categories'));
    }

    public function store()
    {
        $data = $_POST;
        $conn = Database::connect();

        // get type from category
        $stmt = $conn->prepare("SELECT type FROM categories WHERE id=?");
        $stmt->bind_param("i", $data['category_id']);
        $stmt->execute();
        $category = $stmt->get_result()->fetch_assoc();

        if (!$category) {
            echo "Invalid category";
            return;
        }

        $type = $category['type'];

        $conn->begin_transaction();

        try {
            $product_id = $this->product->create([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'brand' => $data['brand'],
                'inStock' => $data['inStock'],
                'category_id' => $data['category_id'],
                'type' => $type
            ]);

            // upload images
            $this->uploadImages($_FILES['images'], 'products', $this->image, $product_id);


            if ($type == 'ac') {
                $this->ac->create([
                    'product_id' => $product_id,
                    'horsepower' => $data['horsepower'],
                    'energy_rating' => $data['energy_rating']
                ]);
            }

            if ($type == 'water_filter') {
                $this->filter->create([
                    'product_id' => $product_id,
                    'number_of_stages' => $data['number_of_stages']
                ]);
            }

            $conn->commit();

        } catch (Exception $e) {
            $conn->rollback();
            echo $e->getMessage();
            return;
        }

        $this->redirect('admin/products');
    }

    public function edit()
    {
        $id = $_GET['id'];
        $product = $this->product->getWithRelations($id);
        $categories = $this->category->getAll();

        $this->view('admin/products/edit', compact('product', 'categories'));
    }

    public function update()
    {
        $id = $_POST['id'];
        // UPDATE products SET price=?, inStock=? WHERE id=?
        $this->product->update($id, [
            'price' => $_POST['price'],
            'inStock' => $_POST['inStock']
        ]);

        // upload new images
       // applying Dry Principle to avoid code repetition in uploading images for both create and update methods
        $this->uploadImages($_FILES['images'], 'products', $this->image, $id);
        $this->redirect('admin/products');
    }

    public function delete()
    {
        $id = $_GET['id'];

        $images = $this->image->getByProductId($id);
        
        foreach ($images as $img) {
            // before deleting the image record from the database we need to delete the actual image file from the server to avoid orphan files and to save storage space
            $path = __DIR__ . '/../../uploads/' . $img['image'];
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $this->product->delete($id);

        $this->redirect('admin/products');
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
       $this->redirect('admin/products/edit?id=' . $img['product_id']);
    }
}