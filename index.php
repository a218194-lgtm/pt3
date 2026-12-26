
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

    require_once 'views/home.php';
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
