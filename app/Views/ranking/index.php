<?php
require_once __DIR__ . "/../../Controllers/auth.php";
requireLogin();
$user = $_SESSION['user'];

try{ 
    $user = new User();
    $data = $user->fetchAll();
    $rankedData = [];
    $rank = 1;
    foreach($data as $user){
        $user['rank'] = $rank++;
        $rankedData[] = $user;
    }
    $data = $rankedData;
} catch (\Exception $e) {
error_log("Erro ao buscar ranking de guildas: " . $e->getMessage());
    $data = [];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/public/css/reset.css">
    <link rel="stylesheet" href="/public/css/ranking/style.css">
    <title>Global Ranking</title>
</head>
<body>
    <navbar class="side-nav">
        <a href="http://localhost/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        <a href="http://localhost/app/Views/play" class="nav-item"><img class="img" src="/public/img/navbar/play.png" alt="Play" srcset=""></a>
        <a href="http://localhost/app/Controllers/UserController.php?a=RankUsers" class="nav-item"><img class="img" src="/public/img/navbar/global.png" alt="Global" srcset=""></a>
        <a href="http://localhost/app/Controllers/GuildController.php?guild_name=&guild_id=" class="nav-item  actual-page"><img class="img" src="/public/img/navbar/guild.png" alt="Guild" srcset=""></a>
        <a href="#" class="nav-item"><img class="img" src="/public/img/navbar/config.png" alt="Config" srcset=""></a>
        <a href="/app/Controllers/LoginController.php?a=logout" class="nav-item"><img class="img" src="/public/img/navbar/logout.png" alt="Logout" srcset=""></a>
    </navbar>

    <div class="search-bar">
        <form class="search" method="GET" action="/app/Controllers/GuildController.php?a=search">
            <div>Buscar por:</div>
            <div>
                <label for="username">Username</label>
                <input type="text" class="form-input" placeholder="Nome" name="username">
            </div>
            <button type="submit">Procurar user</button>
        </form>
    </div>
    <?php if( isset($data) && empty($data)):?>
        <p>Nenhum user foi encontrada!</p> 
    <?php elseif( isset($data) && !empty($data)):?>  
        <table class="table-container" id="table-container">
            <thead class="table-header">
                <tr class="table-header">
                    <th># Rank</th>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody class="table-body">
                <?php foreach($data as $user): ?>
                    <tr class="table-row">
                        <td class="table-cell" style="margin-left:10vw;"><?php echo htmlspecialchars($user['rank'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($user['id'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($user['username'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($user['score'])?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php else:?>
    <?php endif;?> 
    
</body>
</html>