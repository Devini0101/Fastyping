<?php
require_once __DIR__ . "/../../Controllers/auth.php";
require_once __DIR__ . '/../../Controllers/GameController.php';
requireLogin();
$user = $_SESSION['user'];

$game = new Game();
$selectWords = $game->loadRandomWords();
$selectWordsjson = json_encode($selectWords);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/reset.css">
    <link rel="stylesheet" href="/public/css/play/style.css">
    <link rel="stylesheet" href="/public/css/game/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Game</title>
</head>
<body>
    <div class="font-mono flex flex-row w-full">
        <navbar class=" bg-gray-500 pr-5 h-screen items flex items-center flex-col justify-center">
            <a href="http://fastyping.com/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
            <a href="http://fastyping.com/app/Views/play" class="nav-item actual-page"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
            <a href="#" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
            <a href="http://fastyping.com/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>
            <a href="#" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
            <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
        </navbar>
        <div class="flex flex-row justify-center items-center w-full">
            <div class="flex flex-row items-center justify-center w-30 p-6">
                <script id="palavras-data" type="application/json">
                    <?php
                        echo $selectWordsjson;
                    ?>
                </script>
                <div class="container" id="container">
                    <div class="light-text">
                        Tempo: <span id="timer">60</span>s | Pontuação:<span id="score">0</span>
                    </div>
            
                    <div id="display"></div>
            
                    <!-- <input type="text" id="inputField" autocomplete="off" autofocus> -->
                </div>

            </div>
        </div>
    </div>
    <script src="/public/js/play/script.js"></script>
    <div id="concluedGame">
    <form action="/app/Controllers/UserController.php?a=storeScore" method="POST">
            <input type="hidden" id="userscore" name="points" value="0">
            <button type="submit">Concluir jogo</button>
    </form>
    </div>
</body>
</html>
