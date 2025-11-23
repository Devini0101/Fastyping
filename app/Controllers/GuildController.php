<?php
require_once __DIR__ . "/UserController.php";
require_once __DIR__ . '/../Models/Guild.php';

$action = $_GET['a'] ?? null;
$controller = new GuildController;
if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create'){
    $controller->create();
}elseif($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'search'){
    $controller->search();
}elseif($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'joinGuild'){
    $controller->joinGuild();
}elseif($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'qg'){
    $controller->quitGuild();
}elseif($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'home' ){
    $controller->ShowGuild();
}
else{
    $controller->search();
}

class GuildController{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index(){
        header('Location: /app/Views/guild');
    }

    public function search(){
        $guild = new Guild();
        $id = $_GET['guild_id'] ?? null;
        $name = $_GET['guild_name'] ?? null;
        $data = [];
        if ($id == null && $name == null) {
            // Se $_GET estiver vazio, executa a consulta geral
            $data = $guild->fetchAll();
        }else {
            $sanitizedName = htmlspecialchars(strip_tags($name),ENT_QUOTES,'UTF-8');
            $data = $guild->completeSearch($id,$sanitizedName);
        }
        $_SESSION['user']['error'] = NULL;
        include __DIR__ . '/../Views/guild/index.php';
        exit();
    }

    public function create(){
        $guild = new Guild();
        $name = $_POST['name'] ?? '';
        $password = $_POST['password'] ?? '';
        $public = $_POST['public'] ?? '';
        $private = $_POST['private'] ?? '';

        if ($private == "on" && ( empty($name) || empty($password) )) {
            $_SESSION['user']['error'] = "Os cambos devem estar preenchidos";
            header('Location: /app/Views/guild');
            exit();
        }
        if($public == "on" && empty($name)){
            $_SESSION['user']['error'] = "O campo de nome deve ser preenchido";
            header('Location: /app/Views/guild');
            exit;
        }

        $sanitizedName = htmlspecialchars(strip_tags($name),ENT_QUOTES,'UTF-8');
        if($public == "on"){
            $guild->create($sanitizedName,NULL);
        }else{
            $guild->create($sanitizedName,$password);
        }

        unset($_SESSION['user']['error']);
        header('Location: /app/Controllers/GuildController.php?guild_name=&guild_id=');
    }

    public function updateGuildScore($guildId,$newscore){
        $guild = new Guild();
        $score = $newscore;
        $guildId = $guildId;
        $guild->update($guild,$score);
    }

    public function joinGuild(){
        $guildId = $_POST['guildId'];
        $guild = new Guild();
        if(isset($_POST['joinPassword'])){
            $password = $_POST['joinPassword'];
            //SE TIVER SENHA É PARA GUILDA PRIVADA E A SENHA TEM Q BATE SE NÃO LOGA ERRO
            $guildFound = $guild->search($guildId);
            if (!password_verify($password, $guildFound[0]['password'])) {
                $_SESSION['user']['error'] = "Senha incorreta para guilda!";
                header("Location: /app/Controllers/GuildController.php?guild_name=&guild_id=");
                exit;
            }

            if ($guildFound['guild_members'] >= 20) {
                $_SESSION['user']['error'] = "A guilda já possui a quantidade excedente de membros!";
                header("Location: /app/Controllers/GuildController.php?guild_name=&guild_id=");
                exit;
            }
            $guild->insertUser($guildId);
            $_SESSION['user']['guild'] = $guildId;
            $_SESSION['user']['guild_score'] = $guildFound['score'];
            $user_id = $_SESSION['user']['id'];
            $user = new User();
            $user->updateUserGuild($guildId,$user_id);
            header("Location: /app/Controllers/GuildController.php?a=home&guild_id=" . $guildId);
            exit();

        }else{
            $guildFound = $guild->search($guildId);
            if($guildFound['guild_members'] >= 20){
                $_SESSION['error'] = "A guilda já possui a quantidade excedente de membros!";
                header("Location: /app/Views/guild");
                exit;
            }

            $guild->insertUser($guildId);
            $guildFound = $guild->search($guildId);
            $_SESSION['user']['guild'] = $guildId;
            $_SESSION['user']['guild_score'] = $guildFound['score'];
            $user_id = $_SESSION['user']['id'];
            $user = new User();
            $user->updateUserGuild($guildId,$user_id);
            header("Location: /app/Controllers/GuildController.php?a=home&guild_id=" . $guildId);
            exit();
        }
    }

    public function quitGuild(){
        $guild_id = $_GET['id'];
        $user_id = $_GET['user_id'];
        $guild = new Guild();
        $guild->removeUser($guild_id,$user_id);
        $_SESSION['user']['guild'] = NULL;
        $_SESSION['user']['guild_score'] = NULL;

        header('Location: /app/Controllers/GuildController.php?guild_name=&guild_id=');
        exit;
    }

    public function ShowGuild(){
        $guildToSearch = $_GET['guild_id'];
        $guild = new Guild();
        $guild_info = $guild->search(intval($guildToSearch));
        $guild_members = $guild->fetchGuildUsers(intval($guild_info[0]['id']));
        $date = date('d/m/Y',strtotime($guild_info[0]['created_at']));

        $hello = 'tafunfandoaq';
        include __DIR__ . '/../Views/guild/guild-home/index.php';
        exit();
    }

}

?>