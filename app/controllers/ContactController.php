<?php

class ContactController
{
    public function index()
    {
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $type = trim($_POST['type'] ?? '');
            $message = trim($_POST['message'] ?? '');

            // Validate required fields
            if (empty($name) || empty($email) || empty($subject) || empty($message)) {
                $_SESSION['error'] = 'Vui lòng điền đầy đủ thông tin bắt buộc';
                header('Location: /Contact');
                exit;
            }

            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = 'Email không hợp lệ';
                header('Location: /Contact');
                exit;
            }

            // TODO: Save to database or send email
            $_SESSION['success'] = 'Cảm ơn bạn đã gửi tin nhắn. Chúng tôi sẽ phản hồi sớm nhất có thể.';
            header('Location: /Contact');
            exit;
        }

        // Load contact form view
        include BASE_PATH . '/app/views/contact/form.php';
    }
}
