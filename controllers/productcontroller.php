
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

        $data = $_POST;
        $this->model->create($data);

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
        $this->model->update($data);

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
