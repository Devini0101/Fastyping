<?php
require_once __DIR__ . "/../../../Controllers/auth.php";
requireLogin();
$user = $_SESSION['user'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/reset.css">
    <link rel="stylesheet" href="/public/css/guild/guild-home/style.css">
    <title>Guild Home</title>
</head>
<body>
    <navbar class="side-nav">
        <a href="http://fastyping.com/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        <a href="http://fastyping.com/app/Views/play" class="nav-item"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
         <a href="http://fastyping.com/app/Controllers/UserController.php?a=RankUsers" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
        <a href="http://fastyping.com/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>
        <a href="http://fastyping.com/app/Views/config" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
        <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
    </navbar>

    <div class="guild-header">
        <h1 class="white-font">Nome da Guilda: <?php echo $guild_info[0]['guild_name']; ?></h1>
        <div style="display: flex; gap:90px;">
            <h2 class="white-font">ID da Guilda: <?php echo $guild_info[0]['id']; ?></h2>
            <?php
            if($guild_info[0]['id'] === intval($user['guild'])){
                 echo "<a style='text-decoration:none;' class='white-font' href='/app/Controllers/GuildController.php?a=qg&id=" . $user['guild'] . "&user_id=" . $user['id'] . "'>Sair</a>"; 
            } ?>
        </div>
    </div>

    <div class="guild-container">
        <div class="guild-info">
            <p class="white-font">Data de criação: <?= $date ?></p>
            <p class="white-font">Pontuação da Guilda: <?= $guild_info[0]['score'] ?></p>
            <p class="white-font">Membros na Guilda: <?= $guild_info[0]['guild_members'] ?> / 20</p>
        </div>

        <div class="guild-members">
            <p class="white-font">Membros da Guilda :</p>
            <?php if(empty($guild_members)){
                echo "<p class='white-font'>A guilda ainda não possui membros !</p>";
            }else{
                echo '
                    <table class="members">
                        <thead>
                            <tr class="membersTableHeader">
                                <th class="white-font">id</th>
                                <th class="white-font">username</th>
                                <th class="white-font">pontuação</th>
                            </tr>
                        </thead>
                    <tbody>';
                foreach($guild_members as $member){
                    echo '<tr class="memberInfo">
                        <td class="white-font">'. $member['id'] . '</td>
                        <td class="white-font">'. $member['username'] . '</td>
                        <td class="white-font">'. $member['score'] . '</td>
                    </tr>';
                }
                echo "</tbody>
                    </table>";
            }?>
        </div>
    </div>
</body>
</html>