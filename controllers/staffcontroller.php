
<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // READ all staffs
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    // CREATE staff
    public function save() {
        $data = $_POST;

        if (
            empty($data['staff_username']) ||
            empty($data['staff_password']) ||
            empty($data['staff_role'])
        ) {
            $this->flash('Username, password and role are required.', 'danger');
            $this->index();
            return;
        }

        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'])) {
            $this->flash('Invalid staff role.', 'danger');
            $this->index();
            return;
        }

        $result = $this->model->create($data);

        if ($result) {
            $this->flash('Staff created successfully.', 'success');
        } else {
            $this->flash('Unable to create staff.', 'danger');
        }

        $this->index();
    }

    // READ one staff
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

    // UPDATE staff
    public function update() {
        $data = $_POST;

        if (
            empty($data['staff_username']) ||
            empty($data['staff_role'])
        ) {
            $this->flash('Username and role are required.', 'danger');
            $this->index();
            return;
        }

        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'])) {
            $this->flash('Invalid staff role.', 'danger');
            $this->index();
            return;
        }

        $result = $this->model->update($data);

        if ($result) {
            $this->flash('Staff updated successfully.', 'success');
        } else {
            $this->flash('Unable to update staff.', 'danger');
        }

        $this->index();
    }

    // DELETE staff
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
