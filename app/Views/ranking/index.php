<?php
require_once __DIR__ . "/../../Controllers/auth.php";
requireLogin();
$user = $_SESSION['user'];
$rankCounter = 1;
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
    <?php include __DIR__ . '/../layouts/navbar.php'?>

    <?php if( isset($data) && empty($data)):?>
        <p>Nenhum usuário foi encontrado!</p>
    <?php elseif( isset($data) && !empty($data)):?>  
        <table class="table-container" id="table-container">
            <thead class="table-header">
                <tr class="table-header">
                    <th># Rank</th>
                    <th>Nome</th>
                    <th>Score</th>
                    <th>Guilda</th>
                </tr>
            </thead>
            <tbody class="table-body">
                <?php foreach($data as $user): ?>
                    <tr class="table-row">
                        <td class="table-cell" style="margin-left:10vw;"><?= $rankCounter ?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($user['username'])?></td>
                        <td class="table-cell"><?php echo htmlspecialchars($user['score'])?></td>
                        <td class="table-cell"><?php echo ($user['guild_name'] === null) ? "Não possui guilda" : $user['guild_name'];?></td>
                    </tr>
                <?php $rankCounter++ ?>
                <?php endforeach ?>
            </tbody>
        </table>
    <?php else:?>
    <?php endif;?>
</body>
</html>