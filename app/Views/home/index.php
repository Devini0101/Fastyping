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
    <title>Home</title>
</head>
<body>
    <h3>Seja bem vindo novamente <?= htmlspecialchars($user["username"]) ?></h3>

    <p>Score Global: <strong><?= htmlspecialchars($user['global_score']) ?></strong></p>
  <p>Score na Guilda: <strong><?= htmlspecialchars($user['guild_score']) ?></strong></p>
    <a href="/app/Controllers/LoginController.php?a=logout">Sair</a>
</body>
</html>