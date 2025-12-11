<?php
require_once __DIR__ . "/../Models/User.php";
require_once __DIR__ . '/../Models/Guild.php';
$action = $_GET['a'] ?? null;
$controller = new UserController;
if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'storeScore'){
    $controller->storeScore();
}elseif($_SERVER['REQUEST_METHOD'] === "GET" && $action === 'RankUsers'){
    $controller->RankUsers();
}elseif($_SERVER['REQUEST_METHOD'] === "POST" && $action === 'setPreferences'){
    $controller->setPreferences();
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

    public function storeScore(){
        $user = new User();
        $useriD = $_SESSION['user']['id'];
        $points = $_POST['points'];
        if(isset($_SESSION['user']['guild'])){
            $guild = new Guild;
            $guild->update($_SESSION['user']['guild'],$points);
        }
        $user->RegisterPoints($useriD,$points);
        $userInfo = $user->findById($useriD);
        $_SESSION['user']['guild_score'] = $userInfo['guild_score'];
        $_SESSION['user']['global_score'] = $userInfo['score'];
        header("Location: /app/Views/home/");
    }

    public function RankUsers(){
        $user = new User();
        $guild = new Guild();
        $data = $user->FetchAll();
        foreach($data as &$user){ //&$ deixa de ser uma cópia e se tornar uma referência dentro do array
            $guildInfo = $guild->search($user['guild_id']);
            if(!empty($guildInfo) && isset($guildInfo[0]['guild_name'])){
                $user['guild_name'] = $guildInfo[0]['guild_name'];
            }else{
                $user['guild_name'] = null;
            }
        }
        unset($user);
        include __DIR__ . '/../Views/ranking/index.php';
    }

    public function setPreferences(){
        $user = new User();
        if(isset($_POST['language']) && ($_POST['language'] !== $_SESSION['user']['language'])){
            $user->updateUserLanguage($_SESSION['user']['id'],$_POST['language']);
            $_SESSION['user']['language'] = $_POST['language'];
        }
        if(isset($_POST['username']) && ($_POST['username'] !== $_SESSION['user']['username'] )){
            $user->updateUsername($_SESSION['user']['id'],$_POST['username']);
            $_SESSION['user']['username'] = $_POST['username'];
        }
        if(isset($_POST['password']) && ($_POST['password'] !== $_SESSION['user']['password'] )){
            $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $user->updatePassword($_SESSION['user']['id'],$hashedPassword);
            $_SESSION['user']['password'] = $hashedPassword;
        }
        header('Location: /app/Views/config');
    }
}
?>