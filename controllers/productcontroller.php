
<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("productmodel");
    }

    // Check Admin permission
    private function requireAdmin() {
        if (
            !isset($_SESSION['staff']) ||
            $_SESSION['staff']['staff_role'] !== 'Admin'
        ) {
            http_response_code(403);

            echo "<h1>403 - Access Denied</h1>";
            echo "<p>You do not have permission to perform this action.</p>";
            echo "<a href='" . BASE_URL . "productcontroller/index'>Back to Products</a>";

            exit;
        }
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Upload product image
    // Returns filename on success, null if no file selected, false on error.
    private function uploadProductImage($required = false) {
        if (
            !isset($_FILES['product_image']) ||
            $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            if ($required) {
                $this->flash('Please select a product image.', 'danger');
                return false;
            }

            return null;
        }

        $file = $_FILES['product_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->flash('Image upload failed. Please try again.', 'danger');
            return false;
        }

        // Check actual file type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if (!array_key_exists($mime, $allowedTypes)) {
            $this->flash('Invalid file. Please upload JPG, PNG, GIF or WEBP images only.', 'danger');
            return false;
        }

        // Check that the uploaded file is a valid image
        if (getimagesize($file['tmp_name']) === false) {
            $this->flash('The uploaded file is not a valid image.', 'danger');
            return false;
        }

        // Images folder in project root
        $uploadDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;

        if (!is_dir($uploadDirectory)) {
            if (!mkdir($uploadDirectory, 0755, true)) {
                $this->flash('Unable to create the images folder.', 'danger');
                return false;
            }
        }

        if (!is_writable($uploadDirectory)) {
            $this->flash('The images folder is not writable.', 'danger');
            return false;
        }

        // Generate a unique filename
        $extension = $allowedTypes[$mime];
        $filename = 'product_' . bin2hex(random_bytes(8)) . '.' . $extension;

        $destination = $uploadDirectory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->flash('Unable to save the uploaded image.', 'danger');
            return false;
        }

        return $filename;
    }

    // READ all products - Admin and Normal Staff
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    // CREATE product - Admin only
    public function save() {
        $this->requireAdmin();

        $image = $this->uploadProductImage(true);

        if ($image === false) {
            $this->index();
            return;
        }

        $data = $_POST;
        $data['product_image'] = $image;

        $result = $this->model->create($data);

        if (!$result) {
            $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $image;

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            $this->flash('Unable to create product. Please check the product details.', 'danger');
            $this->index();
            return;
        }

        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    // EDIT product - Admin only
    public function edit($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll()
        ]);
    }

    // UPDATE product - Admin only
    public function update() {
        $this->requireAdmin();

        $data = $_POST;

        // Get the existing product
        $aproduct = $this->model->readById($data['original_product_num']);

        if (!$aproduct) {
            $this->flash('Product not found.', 'danger');
            $this->index();
            return;
        }

        // Keep existing image if no new image is uploaded
        $image = $this->uploadProductImage(false);

        if ($image === false) {
            $this->index();
            return;
        }

        if ($image === null) {
            $data['product_image'] = $aproduct['fld_product_image'];
        } else {
            $data['product_image'] = $image;
        }

        $result = $this->model->update($data);

        if (!$result) {
            // Remove newly uploaded image if database update fails
            if ($image !== null) {
                $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . $image;

                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $this->flash('Unable to update product. Please try again.', 'danger');
            $this->index();
            return;
        }

        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    // DELETE product - Admin only
    public function delete($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            exit;
        }

        $this->model->delete($id);

        $this->flash('Product deleted successfully.', 'danger');
        $this->index();
    }
}

?>
