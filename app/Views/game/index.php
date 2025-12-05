<?php
require_once __DIR__ . "/../../Controllers/auth.php";
require_once __DIR__ . '/../../Controllers/GameController.php';
requireLogin();
$user = $_SESSION['user'];

$game = new Game();
$selectWords = $game->loadRandomWords(10);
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
    <title>Game</title>
</head>
<body>
    <navbar class="side-nav">
        <a href="http://fastyping.com/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        <a href="http://fastyping.com/app/Views/play" class="nav-item actual-page"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
         <a href="http://fastyping.com/app/Controllers/UserController.php?a=RankUsers" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
        <?php
            if($user['guild'] !== NULL){
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?a=home&guild_id='. $user['guild'] .'" class="nav-item"  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
            else{
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
        ?>
        <a href="http://fastyping.com/app/Views/config" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
        <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
    </navbar>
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
    <script src="/public/js/play/script.js"></script>
</body>
</html>
