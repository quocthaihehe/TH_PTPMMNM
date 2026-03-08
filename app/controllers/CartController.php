<?php

class CartController
{
    private $productModel;

    public function __construct()
    {
        require_once BASE_PATH . '/config/database.php';
        require_once BASE_PATH . '/app/models/ProductModel.php';
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
    }

    private function initCart()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index()
    {
        $this->initCart();
        
        $cartItems = [];
        $totalPrice = 0;
        
        // Fetch product details from database
        foreach ($_SESSION['cart'] as $productId => $item) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $product->quantity = $item['quantity'];
                $product->subtotal = $product->price * $item['quantity'];
                $cartItems[] = $product;
                $totalPrice += $product->subtotal;
            }
        }
        
        $cartData = [
            'items' => $cartItems,
            'totalPrice' => $totalPrice,
            'totalQuantity' => count($cartItems)
        ];
        
        include BASE_PATH . '/app/views/cart/list.php';
    }

    public function add($id)
    {
        $this->initCart();
        
        // Set JSON header first
        header('Content-Type: application/json; charset=utf-8');
        
        $productId = (int)$id;
        
        // Validate product exists
        $product = $this->productModel->getProductById($productId);
        if (!$product) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Sản phẩm không tồn tại'
            ]);
            exit;
        }
        
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        if ($quantity <= 0) $quantity = 1;
        
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$productId] = [
                'product_id' => $productId,
                'quantity' => $quantity
            ];
        }
        
        // Return JSON response for AJAX
        echo json_encode([
            'success' => true,
            'message' => 'Sản phẩm đã được thêm vào giỏ hàng',
            'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
        ]);
        exit;
    }

    public function update()
    {
        $this->initCart();
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $quantity = (int)($_POST['quantity'] ?? 0);
            
            if ($productId <= 0) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID sản phẩm không hợp lệ'
                ]);
                exit;
            }
            
            if ($quantity > 0) {
                if (isset($_SESSION['cart'][$productId])) {
                    $_SESSION['cart'][$productId]['quantity'] = $quantity;
                }
            }
            
            // Calculate totals
            $totalPrice = 0;
            foreach ($_SESSION['cart'] as $id => $item) {
                $product = $this->productModel->getProductById($id);
                if ($product) {
                    $totalPrice += $product->price * $item['quantity'];
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Giỏ hàng đã được cập nhật',
                'totalPrice' => $totalPrice,
                'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            exit;
        }
        
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
        exit;
    }

    public function remove()
    {
        $this->initCart();
        header('Content-Type: application/json; charset=utf-8');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int)($_POST['product_id'] ?? 0);
            
            if ($productId <= 0) {
                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'message' => 'ID sản phẩm không hợp lệ'
                ]);
                exit;
            }
            
            if (isset($_SESSION['cart'][$productId])) {
                unset($_SESSION['cart'][$productId]);
            }
            
            // Calculate totals
            $totalPrice = 0;
            foreach ($_SESSION['cart'] as $id => $item) {
                $product = $this->productModel->getProductById($id);
                if ($product) {
                    $totalPrice += $product->price * $item['quantity'];
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Sản phẩm đã được xóa',
                'totalPrice' => $totalPrice,
                'cartCount' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            exit;
        }
        
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Method not allowed'
        ]);
        exit;
    }

    public function clear()
    {
        $_SESSION['cart'] = [];
        header('Location: /Cart');
        exit;
    }

    public function getCartData()
    {
        $this->initCart();
        
        $cartItems = [];
        $totalPrice = 0;
        
        foreach ($_SESSION['cart'] as $productId => $item) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $product->quantity = $item['quantity'];
                $product->subtotal = $product->price * $item['quantity'];
                $cartItems[] = $product;
                $totalPrice += $product->subtotal;
            }
        }
        
        return [
            'items' => $cartItems,
            'totalPrice' => $totalPrice,
            'totalQuantity' => count($cartItems)
        ];
    }
}
