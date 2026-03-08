<?php
session_start();

define('BASE_PATH', __DIR__);

// Auto-detect the subdirectory prefix so the app works regardless of
// whether it's served as a virtual host (root) or as a subdirectory of localhost.
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . $scriptDir);

$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

$controllerName = (isset($url[0]) && $url[0] != '') ? ucfirst($url[0]) . 'Controller' : 'HomeController';
$action = (isset($url[1]) && $url[1] != '') ? $url[1] : 'index';
$param = $url[2] ?? null;

$controllerFile = BASE_PATH . '/app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . htmlspecialchars($controllerName));
}

require_once $controllerFile;
$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . htmlspecialchars($action));
}

if ($param !== null) {
    $controller->$action($param);
}
else {
    $controller->$action();
}
?>