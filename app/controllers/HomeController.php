<?php
require_once(__DIR__ . '/../../config/database.php');
require_once(__DIR__ . '/../models/ProductModel.php');
require_once(__DIR__ . '/../models/CategoryModel.php');

class HomeController
{
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
    }

    public function index()
    {
        // Lay san pham noi bat (toi da 8 san pham)
        $allProducts = $this->productModel->getProducts();
        $featuredProducts = array_slice($allProducts, 0, 8);
        $categories = $this->categoryModel->getCategories();
        $totalProducts = count($allProducts);
        include BASE_PATH . '/app/views/home/index.php';
    }
}
?>
