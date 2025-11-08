<?php
// essa file é responsável pelo redirecionamento através da rota passada pela URL
require_once __DIR__ . '/../app/Controllers/UserController.php';
$route = [];
$uri = parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);

//switch mais prático pela qtde de rotas
switch($uri){
    case '/':
        case'/home':
            require __DIR__ . '/../app/Views/home/index.php';
            break;

    case '/login':
        $controller = new UserController();
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $controller->login();
        }else{
            $controller->showLogin();
        }
        break;

    case '/register':
        $controller = new UserController();
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $controller->register();
        }else{
            require __DIR__ . '/../app/Views/register/index.php';
        }
        break;

    default:
        http_response_code(404);
        echo 'página não encontrada';
}
?>