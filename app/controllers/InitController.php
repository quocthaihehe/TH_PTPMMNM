<?php
require_once(__DIR__ . '/../../config/database.php');
require_once(__DIR__ . '/../models/ProductModel.php');

class InitController
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function assignImages()
    {
        // Get uploads directory path
        $uploads_dir = dirname(dirname(__DIR__)) . '/uploads/';
        if (!is_dir($uploads_dir)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Uploads folder not found'
            ]);
            exit;
        }

        $files = array_diff(scandir($uploads_dir), array('.', '..'));
        
        if (empty($files)) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'No image files in uploads folder'
            ]);
            exit;
        }

        $files_array = array_values($files);
        $file_index = 0;

        // Get products without images
        $query = "SELECT id FROM product WHERE image IS NULL OR image = '' ORDER BY id";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_OBJ);

        $updated_count = 0;

        foreach ($products as $product) {
            if ($file_index < count($files_array)) {
                $image_file = $files_array[$file_index];
                
                $update_query = "UPDATE product SET image = :image WHERE id = :id";
                $update_stmt = $this->db->prepare($update_query);
                $update_stmt->bindParam(':image', $image_file);
                $update_stmt->bindParam(':id', $product->id, PDO::PARAM_INT);
                
                if ($update_stmt->execute()) {
                    $updated_count++;
                    $file_index++;
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => "Updated $updated_count products with images",
            'files_used' => $file_index,
            'products_updated' => $updated_count
        ]);
        exit;
    }
}
?>
