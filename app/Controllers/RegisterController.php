<?php
require_once __DIR__ . "/../Models/User.php";
require_once __DIR__ . "/UserController.php";

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new RegisterController;
    $controller->register();
}
class RegisterController{
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function register(){
        $userModel = new User();
        $username = htmlspecialchars(trim($_POST["username"]), ENT_QUOTES, 'UTF-8');
        $firstname = htmlspecialchars(trim($_POST["name"]), ENT_QUOTES, 'UTF-8');
        $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);

        $existingUser = $userModel->findByUsernameOrEmail($username, $email);
        if ($existingUser) {
            $_SESSION['error'] = "Usuário ou e-mail já cadastrados!";
            header("Location: /app/Views/register");
            exit;
        }

        $password = $_POST["password"];

        if ($userModel->findByUsername($username)) {
            $_SESSION['error'] = "Usuário já existe.";
            header("Location: /app/Views/register");
            exit;
        }
        if ( $password !== $_POST["confirm_password"]) {
            $_SESSION['error'] = "As senhas não coincidem.";
            header("Location: /app/Views/register");
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $created = $userModel->create($username, $firstname, $email, $hashedPassword);

        if($created){
            $_SESSION["user"] = $username;
            $userinfo = $userModel->findByUsername($username);
            $_SESSION['user'] = [
            'id' => $userinfo['id'],
            'username' => $username,
            'password'=> $password,
            'guild_score' => $user['guild_score'] ?? 0,
            'global_score' => $user['global_score'] ?? 0,
            'guild' => $user['guild'] ?? NULL,
            'language' => 'portuguese',
            'theme' => 'light'
        ];

            header("Location: /app/Views/home");
        }else{
            $_SESSION["error"] = "Erro ao criar usuário";
            header("location: /app/Views/register");
        }
    }

}
?>