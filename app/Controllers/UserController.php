<?php
require_once __DIR__ . "/../Models/User.php";

$action = $_GET['a'] ?? null;
$controller = new userController;
if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create'){
    $controller->login();
}else{
    $controller->RankUsers();
}

class UserController{

    public function __construct() {
        // Cria uma instância do Model que o controller vai manipular
        $userModel = new User();

        // (Opcional) Se quiser garantir que sessões estejam ativas
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function showLogin(){
        require __DIR__ . "/app/Views/login/login.php";
    }

    public function login(){
        //utiliza o construct para construir um obj da classe de Usuario
        $userModel = new User();
        $user = $userModel->findByUsername($_POST['username']);

        if(($_POST['password'] === $_POST["password_confirm"])){
            if($user && password_verify($_POST["password"],$user["password"])){
                session_start();
                $_SESSION['user'] = $user['username'];
                header("Location: /app/Views/home/");
            }else{
                $error = "Usuário ou senha incorretos.";
                require __DIR__ . '/../Views/user/login.php';
            }
        }
    }

    public function RankUsers(){
        $user = new User();
        $name = $_GET['username'] ?? null;
        $id = $_GET['id'] ?? null; 
        if ($id == null && $name == null){
            $data = $user->FetchAll();
        } else{
            $sanitezedName = htmlspecialchars(strip_tags($name), ENT_QUOTES, 'UTF-8');
            $data = $user->findByUsername($_GET['username']);
        }
        include __DIR__ . '/../Views/ranking/index.php';

    }
    
}
?>