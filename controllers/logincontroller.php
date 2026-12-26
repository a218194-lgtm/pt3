
<?php

class LoginController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("loginmodel");

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Display login page
    public function index() {
        if (isset($_SESSION['staff'])) {
            if ($_SESSION['staff']['staff_role'] === 'Admin') {
                header("Location: " . BASE_URL);
            } else {
                header("Location: " . BASE_URL . "productcontroller/index");
            }
            exit;
        }

        $this->view("login");
    }

    // Process login
    public function authenticate() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "logincontroller/index");
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $this->view("login", [
                "error" => "Please enter username and password."
            ]);
            return;
        }

        $staff = $this->model->login($username, $password);

        if ($staff) {
            session_regenerate_id(true);

            $_SESSION['staff'] = [
                'staff_num' => $staff['fld_staff_num'],
                'staff_name' => $staff['fld_staff_name'],
                'staff_email' => $staff['fld_staff_email'],
                'staff_role' => $staff['fld_staff_role']
            ];

            // Redirect based on staff role
            if ($staff['fld_staff_role'] === 'Admin') {
                header("Location: " . BASE_URL);
            } else {
                header("Location: " . BASE_URL . "productcontroller/index");
            }

            exit;
        }

        $this->view("login", [
            "error" => "Invalid username or password."
        ]);
    }

    // Logout
    public function logout() {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header("Location: " . BASE_URL . "logincontroller/index");
        exit;
    }
}

?>
