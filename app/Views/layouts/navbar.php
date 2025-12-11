<?php
$current = $_SERVER['REQUEST_URI'];

if (!empty($user['guild'])) {
    // Se o usuário tem guilda
    if (str_contains($current, '/app/Controllers/GuildController.php?a=home')) {
        //dentro do home da guilda, no prox clique irá para o rank
        $guildLink = '/app/Controllers/GuildController.php?a=search';
    } else {
        //Não está dentro de uma guilda, mostra o rank
        $guildLink = '/app/Controllers/GuildController.php?a=home&guild_id=' . $user['guild'];
    }
} else {
    $guildLink = '/app/Controllers/GuildController.php?a=search';
}

$guildActive =str_contains($current, '/app/Controllers/GuildController.php');
?>
<nav class="side-nav">

    <a href="/app/Views/home"
       class="nav-item <?= ($current === '/app/Views/home') ? 'actual-page' : '' ?>">
       <img class="img" style="transform:scale(1.6);" src="/public/img/navbar/homesecondary.png">
    </a>

    <a href="/app/Views/play"
       class="nav-item <?= ($current === '/app/Views/play') ? 'actual-page' : '' ?>">
       <img class="img" src="/public/img/navbar/play.png">
    </a>

    <a href="/app/Controllers/UserController.php?a=RankUsers"
       class="nav-item <?= ($current === '/app/Controllers/UserController.php?a=RankUsers') ? 'actual-page' : '' ?>">
       <img class="img" src="/public/img/navbar/global.png">
    </a>

   <a href="<?= $guildLink ?>"
       class="nav-item <?= $guildActive ? 'actual-page' : '' ?>">
        <img class="img" src="/public/img/navbar/guild.png">
    </a>

    <a href="/app/Views/config"
       class="nav-item <?= ($current === '/app/Views/config') ? 'actual-page' : '' ?>">
       <img class="img" src="/public/img/navbar/config.png">
    </a>

    <a href="/app/Controllers/LoginController.php?a=logout"
       class="nav-item">
       <img class="img" src="/public/img/navbar/logout.png">
    </a>

</nav>
