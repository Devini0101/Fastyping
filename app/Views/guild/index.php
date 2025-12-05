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
    <link rel="stylesheet" href="/public/css/guild/style.css">
    <title>Guild</title>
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
                <label for="guild_name">Nome da guilda</label>
                <input type="text" class="form-input" placeholder="Nome" name="guild_name">
            </div>
            OU
            <div>
                <label for="guild_id">ID da guilda</label>
                <input type="number" class="form-input" placeholder="ID" name="guild_id">
            </div>
            <button type="submit">Procurar guilda</button>
        </form>
    </div>

    <?php if(isset($user['error']))
            echo '<h1>Os campos devem ser preenchidos para criar a guilda</h1>';
    ?>
    <div class="guild_container" id="guild_container">
        <div class="round">
            <div style="display: flex;">
                <h1 style="margin-bottom: 10px;margin-top:10px">Crie sua própia guilda</h1>
                <button style="float:right;margin-left: 20px;margin-top:5px;" id="exit">X</button>
            </div>
            <form method="POST" action="/app/Controllers/GuildController.php?a=create" class="create_form">
                <div class="form-item">
                    <label for="name">Nome da Guilda</label>
                    <input type="text" name="name" min="3" max="50">
                </div>
                <div class="form-item">
                    <label for="password">Senha</label>
                    <input type="text" name="password">
                </div>

                <button class="submitbtn" type="submit">Criar Guilda</button>
            </form>
        </div>
    </div>
    <?php if( isset($data) && empty($data)):?>
        <p>Nenhuma guilda foi encontrada!</p>
    <?php elseif( isset($data) && !empty($data)): ?>
        <table class="table-container" id="table-container">
            <thead class="table-header">
                <tr class="table-header">
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody class="table-body">
                <?php foreach($data as $guild): ?>
                    <tr class="table-row">
                        <td class="table-cell" style="margin-left:10vw;"><?php echo htmlspecialchars($guild['id'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($guild['guild_name'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($guild['score'])?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
        <!-- else dont show nothing -->
    <?php else:?>
    <?php endif;?>
        <div class="fab-container">
            <btn class="fab" id="fab">+</btn>
        </div>
    <script src="/public/js/guild/script.js"></script>
</body>
</html>