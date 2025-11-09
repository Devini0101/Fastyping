<?php
require_once __DIR__ . '/../app/Controllers/UserController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

switch ($uri) {
    case '/':
    case '/home':
        require __DIR__ . '/../app/Views/home/index.php';
        break;

    case '/login':
        $controller = new UserController();
        if ($method === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;

    case '/register':

    default:
        http_response_code(404);
        echo 'Página não encontrada';
}
?>
