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
    <link rel="stylesheet" href="/public/css/guild/guild-home/style.css">
    <link rel="stylesheet" href="/public/css/styles.css">
    <title>Guild Home</title>
</head>
<body>
    <?php include __DIR__ . '/../layouts/navbar.php'?>

    <div class="flex justify-center items-center w-[90vw] h-[97vh] !ml-[6vw] mt-[1vh] bg-gray-500" id="main-container">
            <div class="flex justify-start items-start w-[80vw] h-[80vh] bg-red-300">
                    <form action="/app/Controllers/UserController.php?a=setPreferences" method="POST" class="flex justify-between w-[60vw] gap-[2vw]">

                        <div class="rounded border border-black w-[9vw] h-[3vh] bg-white hover:bg-gray-300">
                            <label for="language">Lingua</label>
                            <select name="language" class="cursor-default hover:cursor-pointer" id="languageSelector">
                                <option value="english" <?php $_SESSION['user']['language'] === "english" ? 'selected' : '' ?> >Inglês</option>
                                <option value="portuguese" <?php !isset($_SESSION['user']['language']) || ($_SESSION['user']['language'] === "portuguese") ? 'selected' : ''  ?> >Português</option>
                            </select>
                        </div>

                        <div class="flex rounded justify-center items-center border border-black w-[12vw] h-[3vh] bg-white hover:bg-gray-300" id="usernameDiv">
                            <label for="username">Username:</label>
                            <input disabled type="text" name="username" class="w-[4vw]" id="UsernameChange" value=" <?= $user['username'] ?>">

                            <button id="enableUserChangeBtn" class="ml-[1vw] flex justify-center cursor-default hover:cursor-pointer">
                                <img width="15" height="2" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20fill='currentColor'%20viewBox='0%200%2024%2024'%3E%3Cpath%20d='M3%2017.25V21h3.75L17.81%209.94l-3.75-3.75L3%2017.25zm17.71-10.21a1.003%201.003%200%2000%200-1.42l-2.34-2.34a1.003%201.003%200%2000-1.42%200l-1.83%201.83%203.75%203.75%201.84-1.82z'/%3E%3C/svg%3E"/>
                            </button>
                        </div>

                        <div class="flex rounded justify-center items-center border-2 border-solid border-black w-[12vw] h-[3vh] bg-white hover:bg-gray-300" id="passwordDiv">
                            <label for="password">Senha:</label>
                            <input disabled type="password" name="password" class="w-[4vw]" id="UsernameChangePassword" value="<?= $user['password'] ?>">
                            <button class="cursor-default hover:cursor-pointer" id="showPassword">
                                <img class="w-5 h-5 " src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20fill='none'%20viewBox='0%200%2024%2024'%20stroke='currentColor'%20stroke-width='2'%3E%3Cpath%20d='M1%2012s4-7%2011-7%2011%207%2011%207-4%207-11%207S1%2012%201%2012z'/%3E%3Ccircle%20cx='12'%20cy='12'%20r='3'/%3E%3C/svg%3E"/>
                            </button>
                            <button id="enablePasswordChangeBtn" class="ml-[1vw] flex justify-center cursor-default hover:cursor-pointer">
                                <img width="15" height="2" src="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20fill='currentColor'%20viewBox='0%200%2024%2024'%3E%3Cpath%20d='M3%2017.25V21h3.75L17.81%209.94l-3.75-3.75L3%2017.25zm17.71-10.21a1.003%201.003%200%2000%200-1.42l-2.34-2.34a1.003%201.003%200%2000-1.42%200l-1.83%201.83%203.75%203.75%201.84-1.82z'/%3E%3C/svg%3E"/>
                            </button>
                        </div>

                        <div class="rounded border border-black w-[9vw] h-[3vh] bg-white hover:bg-gray-300">
                            <label for="theme">Tema</label>
                            <select name="theme" class="cursor-default hover:cursor-pointer" id="themeSelector">
                                <option value="dark" <?php $_SESSION['user']['theme'] === "dark" ? 'selected' : '' ?> >Escuro</option>
                                <option value="light" <?php !isset($_SESSION['user']['theme']) || ($_SESSION['user']['theme'] === "light") ? 'selected' : ''  ?> >Claro</option>
                            </select>
                        </div>

                        <div class="flex justify-center items-center w-[12vw] h-[3vh] bg-gray-300 border-2 border-solid rounded">
                            <button class="cursor-default hover:cursor-pointer" type="submit">Salvar Configurações</button>
                        </div>
                    </form>

            </div>
    </div>

    <script src="./../../../public/js/config/script.js"></script>
</body>
</html>