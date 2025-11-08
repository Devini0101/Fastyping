<?php
require_once __DIR__ . "/../Models/User.php";

class UserController{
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

    public function register(){
        $userModel = new User;
        $userModel->create($_POST['username'],$_POST['firstname'],$_POST['email'],$_POST['password']);
        //route to
        header("Location: /app/Views/login/");
    }
}
?>