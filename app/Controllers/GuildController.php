<?php
require_once __DIR__ . "/UserController.php";
require_once __DIR__ . '/../Models/Guild.php';

$action = $_GET['a'] ?? null;
$controller = new GuildController;
if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'create'){
    $controller->create();
}else{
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
            $data = $guild->search($id,$sanitizedName);
        }
        include __DIR__ . '/../Views/guild/index.php';
        exit();
    }

    public function create(){
        $guild = new Guild();
        $name = $_POST['name'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($password)) {
            $_SESSION['user']['error'] = "Os cambos devem estar preenchidos";
            header('Location: /app/Views/guild');
            exit();
        }

        $sanitizedName = htmlspecialchars(strip_tags($name),ENT_QUOTES,'UTF-8');
        $guild->create($sanitizedName,$password);

        header('Location: /app/Views/guild');
    }

    public function updateGuildScore($guildId,$newscore){
        $guild = new Guild();
        $score = $newscore;
        $guildId = $guildId;
        $guild->update($guild,$score);
    }
}

?>