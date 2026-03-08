<?php
require_once(__DIR__ . '/../../config/database.php');
require_once(__DIR__ . '/../models/ProductModel.php');
require_once(__DIR__ . '/../models/CategoryModel.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    public function index()
    {
        $products = $this->productModel->getProducts();
        // Lấy chỉ các danh mục có sản phẩm để hiển thị trong bộ lọc
        $categories = (new CategoryModel($this->db))->getCategoriesWithProducts();
        // Kiểm tra xem có filter từ URL hay không
        $filterCategory = isset($_GET['category']) ? trim($_GET['category']) : '';
        include BASE_PATH . '/app/views/product/list.php';
    }

    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            include BASE_PATH . '/app/views/product/show.php';
        }
        else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    public function add()
    {
        $categories = (new CategoryModel($this->db))->getCategories();
        include BASE_PATH . '/app/views/product/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = $_POST['price'] ?? '';
            $category_id = $_POST['category_id'] ?? null;
            $mau = $_POST['mau'] ?? '';
            $errors = [];
            $image = '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                try {
                    $image = $this->uploadImage($_FILES['image']);
                } catch (Exception $e) {
                    $errors[] = 'Lỗi upload hình ảnh: ' . $e->getMessage();
                }
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image);
            if ($result === true) {
                header('Location: /Product');
                exit;
            }
            elseif (is_array($result)) {
                $errors = array_merge($errors, $result);
            }
            else {
                $errors[] = 'Có lỗi xảy ra khi thêm sản phẩm.';
            }
            
            $categories = (new CategoryModel($this->db))->getCategories();
            include BASE_PATH . '/app/views/product/add.php';
        }
    }

    public function edit($id)
    {
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();
        if ($product) {
            include BASE_PATH . '/app/views/product/edit.php';
        }
        else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            $mau = $_POST['mau'] ?? '';
            $errors = [];
            $image = $_POST['existing_image'];

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                try {
                    $image = $this->uploadImage($_FILES['image']);
                } catch (Exception $e) {
                    $errors[] = 'Lỗi upload hình ảnh: ' . $e->getMessage();
                }
            }

            if (empty($errors)) {
                $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
                if ($edit) {
                    header('Location: /Product');
                    exit;
                }
                else {
                    $errors[] = 'Đã xảy ra lỗi khi lưu sản phẩm.';
                }
            }

            if (!empty($errors)) {
                $product = $this->productModel->getProductById($id);
                $categories = (new CategoryModel($this->db))->getCategories();
                include BASE_PATH . '/app/views/product/edit.php';
            }
        }
    }

    public function delete($id)
    {
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /Product');
            exit;
        }
        else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    private function uploadImage($file)
    {
        $target_dir = BASE_PATH . '/uploads/';
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newFileName = uniqid('img_', true) . '.' . $imageFileType;
        $target_file = $target_dir . $newFileName;

        $check = getimagesize($file['tmp_name']);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh có kích thước quá lớn.");
        }
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed)) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG và GIF.");
        }
        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            throw new Exception("Có lỗi khi tải lên hình ảnh.");
        }
        return $newFileName;
    }
}
?>
