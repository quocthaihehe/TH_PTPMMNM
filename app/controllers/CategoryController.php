<?php
require_once(__DIR__ . '/../../config/database.php');
require_once(__DIR__ . '/../models/CategoryModel.php');

class CategoryController
{
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        $categories = $this->categoryModel->getCategories();
        include BASE_PATH . '/app/views/category/list.php';
    }

    public function list()
    {
        $categories = $this->categoryModel->getCategories();
        include BASE_PATH . '/app/views/category/list.php';
    }

    public function add()
    {
        include BASE_PATH . '/app/views/category/add.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $this->categoryModel->addCategory($name, $description);
            header('Location: /Category');
            exit;
        }
    }

    public function edit($id)
    {
        $category = $this->categoryModel->getCategoryById($id);
        if ($category) {
            include BASE_PATH . '/app/views/category/edit.php';
        }
        else {
            echo "Không tìm thấy danh mục.";
        }
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $this->categoryModel->updateCategory($id, $name, $description);
            header('Location: /Category');
            exit;
        }
    }

    public function delete($id)
    {
        $this->categoryModel->deleteCategory($id);
        header('Location: /Category');
        exit;
    }
}
?>
