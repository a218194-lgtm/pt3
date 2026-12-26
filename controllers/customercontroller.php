
<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Check Admin permission
        if (
            !isset($_SESSION['staff']) ||
            $_SESSION['staff']['staff_role'] !== 'Admin'
        ) {
            http_response_code(403);

            echo "<h1>403 - Access Denied</h1>";
            echo "<p>You do not have permission to access Customer Management.</p>";
            echo "<a href='" . BASE_URL . "'>Back to Home</a>";

            exit;
        }

        $this->model = $this->model("customermodel");
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // READ all customers
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("customers", [
            "customers" => $records,
            "flash" => $flash
        ]);
    }

    // CREATE customer
    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $this->flash('Customer created successfully.', 'success');
        $this->index();
    }

    // READ one customer
    public function edit($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    // UPDATE customer
    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $this->flash('Customer updated successfully.', 'success');
        $this->index();
    }

    // DELETE customer
    public function delete($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            exit;
        }

        $this->model->delete($id);

        $this->flash('Customer deleted successfully.', 'danger');
        $this->index();
    }
}

?>
