
<?php

require_once __DIR__ . '/../core/turnstile_config.php';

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

    // Verify Cloudflare Turnstile CAPTCHA
private function verifyTurnstile($token) {

    if (empty($token)) {
        return false;
    }

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'secret' => TURNSTILE_SECRET_KEY,
            'response' => $token
        ]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return false;
    }

    $result = json_decode($response, true);

    return !empty($result['success']);
}

    // Process login
    public function authenticate() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "logincontroller/index");
            exit;
        }

        // Check Cloudflare CAPTCHA
       $turnstileToken = $_POST['cf-turnstile-response'] ?? '';

    if (!$this->verifyTurnstile($turnstileToken)) {
    $this->view("login", [
        "error" => "Please complete the CAPTCHA verification."
    ]);
    return;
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
