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
    <link rel="stylesheet" href="/public/css/home/style.css">
    <title>Home</title>
</head>
<body>
    <navbar class="side-nav">
        <a href="http://fastyping.com/app/Views/home" class="nav-item actual-page"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        <a href="http://fastyping.com/app/Views/play" class="nav-item"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
         <a href="http://fastyping.com/app/Controllers/UserController.php?a=RankUsers" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
        <?php
            if(isset($user['guild']) && $user['guild'] !== NULL){
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?a=home&guild_id='. $user['guild'] .'" class="nav-item"  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
            else{
                echo '<a href="http://fastyping.com/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>';
            }
        ?>
        <a href="http://fastyping.com/app/Views/config" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
        <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
    </navbar>

    <h3>Seja bem vindo novamente <?= htmlspecialchars($user['username']) ?></h3>

    <p>Score Global: <strong><?= htmlspecialchars($user['global_score']) ?></strong></p>
  <p>Score na Guilda: <strong><?= htmlspecialchars($user['guild_score']) ?></strong></p>

</body>
</html>