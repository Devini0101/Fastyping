<?php
require_once __DIR__ . "/../Models/User.php";
require_once __DIR__ . "/UserController.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new RegisterController;
    //$controller->register();
}
class RegisterController{
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $userModel = new User();
        $username = htmlspecialchars($_POST["username"],ENT_QUOTES, 'UTF-8');
        if( $userModel->findByUsername($username) ){
            $error = "Usuário ou senha incorretos.";
            header("Location: /app/Views/register");
        }else{

            password_verify($_POST["password"],$_POST["confirm_password"]);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $password = $_POST["password"];
            $firstname = htmlspecialchars($_POST["name"],ENT_QUOTES, 'UTF-8');;

            $userModel->create($username,$firstname,$email,$password);
            session_start();
            $_SESSION['user'] = $username;
            header("Location: /app/Views/home");
        }
    }

    public function register(){
            $userModel = new User();
            $username = htmlspecialchars($_POST["username"],ENT_QUOTES, 'UTF-8');
            if( is_null($userModel->findByUsername($username)) && password_verify($_POST["password"],$_POST["confirm_password"])){
                $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
                $password = $_POST["password"];
                $firstname = htmlspecialchars($_POST["name"],ENT_QUOTES, 'UTF-8');;

                $userModel->create($username,$firstname,$email,$password);
                session_start();
                $_SESSION['user'] = $username;
                header("Location: /app/Views/home");
            }else{
                $error = "Usuário ou senha incorretos.";
                header("Location: /app/Views/home");
            }
    }

}
?>