<?php

class CheckoutController
{
    private $productModel;
    private $cartController;

    public function __construct()
    {
        require_once BASE_PATH . '/config/database.php';
        require_once BASE_PATH . '/app/models/ProductModel.php';
        require_once BASE_PATH . '/app/controllers/CartController.php';
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
        $this->cartController = new CartController();
    }

    private function initSession()
    {
        if (!isset($_SESSION['checkout'])) {
            $_SESSION['checkout'] = [];
        }
    }

    public function index()
    {
        // Redirect to info step
        header('Location: /Checkout/info');
        exit;
    }

    public function info()
    {
        $this->initSession();

        // If POST, save customer info and go to payment
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $delivery = trim($_POST['delivery'] ?? '');
            $province = trim($_POST['province'] ?? '');
            $district = trim($_POST['district'] ?? '');
            $ward = trim($_POST['ward'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            // Validation
            $errors = [];
            if (empty($name)) $errors['name'] = 'Vui lòng nhập họ tên';
            if (empty($phone)) $errors['phone'] = 'Vui lòng nhập số điện thoại';
            if (!preg_match('/^0\d{9}$/', $phone) && !empty($phone)) $errors['phone'] = 'Số điện thoại không hợp lệ';
            if (empty($email)) $errors['email'] = 'Vui lòng nhập email';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email không hợp lệ';
            if ($delivery === 'delivery' && (empty($province) || empty($district) || empty($ward))) {
                $errors['address'] = 'Vui lòng chọn địa chỉ giao hàng';
            }

            if (!empty($errors)) {
                $_SESSION['checkout_errors'] = $errors;
                header('Location: /Checkout/info');
                exit;
            }

            // Save to session
            $_SESSION['checkout'] = [
                'name' => $name,
                'phone' => $phone,
                'email' => $email,
                'delivery' => $delivery,
                'province' => $province,
                'district' => $district,
                'ward' => $ward,
                'address' => $address,
                'notes' => $notes
            ];

            header('Location: /Checkout/payment');
            exit;
        }

        // Get cart data
        $cartData = $this->cartController->getCartData();

        // Load info view
        include BASE_PATH . '/app/views/checkout/info.php';
    }

    public function payment()
    {
        $this->initSession();

        // Check if info was filled
        if (empty($_SESSION['checkout'])) {
            header('Location: /Checkout/info');
            exit;
        }

        // If POST, process payment
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $paymentMethod = trim($_POST['payment_method'] ?? '');

            // Validation
            if (empty($paymentMethod)) {
                $_SESSION['payment_error'] = 'Vui lòng chọn phương thức thanh toán';
                header('Location: /Checkout/payment');
                exit;
            }

            // Create order (TODO: Save to database)
            $order = [
                'id' => 'ORD-' . time(),
                'customer' => $_SESSION['checkout'],
                'items' => $this->cartController->getCartData()['items'],
                'totalPrice' => $this->cartController->getCartData()['totalPrice'],
                'paymentMethod' => $paymentMethod,
                'status' => 'pending',
                'createdAt' => date('Y-m-d H:i:s')
            ];

            // Save order and clear cart
            $_SESSION['lastOrder'] = $order;
            $_SESSION['cart'] = [];
            $_SESSION['checkout'] = [];

            // Redirect to success page
            header('Location: /Checkout/success');
            exit;
        }

        // Get cart data
        $cartData = $this->cartController->getCartData();
        $checkoutInfo = $_SESSION['checkout'];

        // Load payment view
        include BASE_PATH . '/app/views/checkout/payment.php';
    }

    public function success()
    {
        if (empty($_SESSION['lastOrder'])) {
            header('Location: /Cart');
            exit;
        }

        $order = $_SESSION['lastOrder'];
        include BASE_PATH . '/app/views/checkout/success.php';
    }
}
