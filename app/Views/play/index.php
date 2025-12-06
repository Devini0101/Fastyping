<?php
require_once __DIR__ . "/../../Controllers/auth.php";
requireLogin();
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/reset.css">
    <link rel="stylesheet" href="/public/css/play/style.css">
    <title>Game</title>
</head>
<body>
    
    <navbar class="side-nav">
        <a href="http://fastyping.com/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        <a href="http://fastyping.com/app/Views/play" class="nav-item actual-page"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
         <a href="http://fastyping.com/app/Controllers/UserController.php?a=RankUsers" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
        <?php
            if($user['guild'] !== NULL){
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?a=home&guild_id='. $user['guild'] .'" class="nav-item"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
            else{
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
        ?>
        <a href="http://fastyping.com/app/Views/config" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
        <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
    </navbar>
    <div class="conteiner">
    <div class="container">
        <h1 class="light-text">Deseja Iniciar o jogo?</h1>

        <div class="rules">
            <h4 class="light-text" style="color:red">Regras:</h4>
            <h5 class="light-text">Ao iniciar o jogo você terá <strong> 1 minuto </strong> para acertar a maior quantidade possível de palavras</h5>
            <p class="light-text">Cada palavra acertada vale <strong>1 ponto</strong></p>
            <p class="light-text">você pode voltar e corrigir a palavra e conseguirá seu ponto</p>
        </div>

        <div class="form-div">
            <form method="POST" action="http://fastyping.com/app/Controllers/GameController.php?a=play" class="form">
                <button type="submit" class="playBtn">Jogar</button>
            </form>
        </div>
    </div>
    </div>
</body>
<script src="/public/js/play/script.js"></script>
</html>
