<?php
require_once __DIR__ . "/../Models/User.php";

$controller = new LoginController;
$action = $_GET['a'] ?? null;

if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'login') {
    $controller->login();
}elseif($action === 'logout'){
    $controller->logout();
}

class LoginController{
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login(){
        //utiliza o construct para construir um obj da classe de Usuario
        $userModel = new User();
        $username = htmlspecialchars(trim($_POST["username"],'UTF-8'));
        $password = $_POST["password"] ?? '';
        $user = $userModel->findByUsername($username);

        if(!$user || !(password_verify($password,$user['password'])) ){
            $_SESSION['error'] = "Usuário ou senha incorretos";
            header("Location: /app/Views/login");
            exit;
        }

         $_SESSION['user'] = [
            'id' => $user['id'],
            'password' => $user['password'],
            'username' => $user['username'],
            'guild' => $user['guild'] ?? null,
            'guild_score' => $user['guild_score'] ?? 0,
            'global_score' => $user['score'] ?? 0,
            'language' => $user['language'] ?? 'portuguese',
            'theme' => $user['theme'] ?? 'light'
        ];

        header("Location: /app/Views/home");
        exit;
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /app/Views/login");
        exit;
    }
}
?>