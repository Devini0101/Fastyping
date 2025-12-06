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
        <a href="http://fastyping.com/app/Views/home" class="nav-item"><img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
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
<div class="main-container">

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
                    <div>
                    <input type="checkbox" name="public" id="public">Pública
                    <input type="checkbox" name="private" id="private">Privada
                    </div>
                </div>
                <div class="form-item">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password">
                </div>

                <button class="submitbtn" type="submit">Criar Guilda</button>
            </form>
        </div>
    </div>
    <?php if( isset($data) && empty($data)):?>
        <p>Nenhuma guilda foi encontrada!</p>
    <?php elseif( isset($data) && !empty($data)): ?>
        <div class="table-container" id="table-container">
            <table class="table">
                <thead class="table-head">
                    <tr class="table-header">
                        <th class="white-font">ID</th>
                        <th class="white-font">Nome</th>
                        <th class="white-font">Pontuação</th>
                        <th class="white-font">Criada em</th>
                        <th class="white-font">Membros</th>
                        <th class="white-font">Status</th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    <?php foreach($data as $guild): ?>
                        <tr class="table-row">
                            <td class="table-cell white-font"><?php echo htmlspecialchars($guild['id'])?></td>
                            <td class="table-cell white-font"><?php echo htmlspecialchars($guild['guild_name'])?></td>
                            <td class="table-cell white-font"><?php echo htmlspecialchars($guild['score'])?></td>
                            <td class="table-cell white-font"><?php echo htmlspecialchars(date('d/m/Y',strtotime($guild['created_at'])))?></td>
                            <td class="table-cell white-font"><?php echo htmlspecialchars($guild['guild_members']) .  "/20"?></td>
                            <td class="table-cell white-font">
                                <?php if($guild['public']){
                                        echo 'Pública';
                                    }else{
                                        echo 'Privada';
                                    }
                                ?>
                            </td>
                            <?php
                            if(($user['guild'] === NULL ) && $guild['public'] == 1){
                            echo
                            '<td><form action="/app/Controllers/GuildController.php?a=joinGuild" method="POST">
                                <input type="hidden" name="guildId" value="' . $guild['id'] . '">
                                <button type="submit" class="btn">Entrar</button>
                            </form></td>';
                            }elseif(($user['guild'] === NULL ) && $guild['public'] == 0){
                                echo '<td><button type="button" class="btn btn-private-join" data-guild-id="' . $guild['id'] . '">Entrar</button></td>';
                            }elseif($user['guild'] !== NULL){
                                echo '<td><a class="show-guild white-font" href="http://fastyping.com/app/Controllers/GuildController.php?a=home&guild_id=' . $guild['id'] . '">Ver</a></td>';
                            }?>
                        </tr>
                        <?php endforeach ?>
                </tbody>
            </table>
        </div>
        <!-- else dont show nothing -->
    <?php else:?>
    <?php endif;?>
        <div class="join-guild-modal" id="joinGuildDiv">
            <form action="/app/Controllers/GuildController.php?a=joinGuild" method="POST" style="display: flex;flex-direction:column;justify-content:center;
            align-items:center;" id="private-password-form">
                <input type="hidden" name="guildId" id="modalGuildIdInput" value="">
                <div class="join-password-fields">
                    <label class="joinPasswordLabel white-font" for="joinPassword">Senha da Guilda</label>
                    <input class="form-input" type="password" name="joinPassword" required>
                </div>
                <div>
                <button class="btn-form" id="submitPassword" type="submit">Entrar</button>
                <button class="btn-form" type="button" id="closeModalBtn">Cancelar</button>
                </div>
            </form>
        </div>
        <?php if(isset($user['guild']) || $user['guild'] === NULL){
        echo '<div class="fab-container">
            <btn class="fab" id="fab">+</btn>
        </div>';
        }else{
           echo '<div class="fab-container">
            <a href="http://fastyping.com/app/Controllers/GuildController.php?a=home&guild_id='. $user['guild'] .'" class="nav-item guild-home"  actual-page"><img src="/public/img/navbar/homesecondary.png" alt="Home" srcset=""></a>
        </div>';
        }
        ?>
    </div>

    <?php if(isset($user['error']))
            echo '<div class="error-div white-font">
                <h1>'. $user['error'] .'</h1>
                </div>';
            ?>
    <script src="/public/js/guild/script.js"></script>
</body>
</html>