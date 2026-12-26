
<?php

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Prevent cached pages after logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (isset($_GET['url'])) {
    $url = explode('/', rtrim($_GET['url'], '/'));
} else {
    $url = array();
}

// Check login session
if (empty($url[0])) {

    if (!isset($_SESSION['staff'])) {
        header("Location: " . BASE_URL . "logincontroller/index");
        exit;
    }

    // Dashboard is only accessible to Admin
    if ($_SESSION['staff']['staff_role'] !== 'Admin') {
        http_response_code(403);

        echo "<h1>403 - Access Denied</h1>";
        echo "<p>You do not have permission to access the Dashboard.</p>";
        echo "<a href='" . BASE_URL . "productcontroller/index'>Back to Products</a>";

        exit;
    }

    require_once 'controllers/dashboardcontroller.php';

$controller = new DashboardController();
$controller->index();
exit;
}

// Allow login controller without authentication
if ($url[0] !== 'logincontroller' && !isset($_SESSION['staff'])) {
    header("Location: " . BASE_URL . "logincontroller/index");
    exit;
}

$controllerName = $url[0];

if (isset($url[1])) {
    $method = $url[1];
} else {
    $method = "index";
}

$params = array_slice($url, 2);
$controllerFile = "controllers/$controllerName.php";

if (file_exists($controllerFile)) {

    require_once $controllerFile;

    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }

} else {
    http_response_code(404);
    echo "Controller not found!";
}

?>
