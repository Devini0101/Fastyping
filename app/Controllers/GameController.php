<?php
require_once __DIR__ . "/UserController.php";
require_once __DIR__ . '/../Models/Game.php';

$action = $_GET['a'] ?? null;
$controller = new GameController;
if($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'play' ){
    $controller->play();
}

class GameController{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();}
    }

    public function play(){

        header('Location: /app/Views/game');
    }

}

?>