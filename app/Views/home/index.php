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
    <div class="screen">
    <?php include __DIR__ . '/../layouts/navbar.php'?>
    <div class="content">
    <div class="user">
        <h3>Seja bem vindo novamente, </h3>
        <h2><?= htmlspecialchars($user['username']) ?></h2>
        <p>Score Global: <strong><?= htmlspecialchars($user['global_score']) ?></strong></p>
        <p>Score na Guilda: <strong><?= htmlspecialchars($user['guild_score']) ?></strong></p>
    </div>
    </div>
    </div>
</body>
</html>