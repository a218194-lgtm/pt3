
<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // READ all staffs
    public function index() {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    // CREATE a new staff
    public function save() {
        $data = $_POST;
        $this->model->create($data);
        $this->flash('Staff created successfully.', 'success');
        $this->index();
    }

    // READ a single staff for editing
    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    // UPDATE a staff
    public function update() {
        $data = $_POST;
        $this->model->update($data);
        $this->flash('Staff updated successfully.', 'success');
        $this->index();
    }

    // DELETE a staff
    public function delete($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        $this->index();
    }
}

?>
