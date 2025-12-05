<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="/public/css/login/style.css">
</head>
<body>
    <h1>Realize seu Login no Fastyping</h1>
    <!-- se tiver erro no form vai ser logado aq -->
    <div class="conteiner">
        <form method="POST" id="form" novalidate action="/app/Controllers/LoginController.php?a=login">
        <?php
            session_start();
                if (isset($_SESSION['error'])) {
                echo "<p style='color:red;font-weight:bold;'>{$_SESSION['error']}</p>";
                unset($_SESSION['error']);
            } ?>
            <div class="div-form">
                <label for="username" class="label">Entre com seu Usuário:</label>
                <input type="text" name="username" id="username" class="input" placeholder="Usuário" min="2" max="15" required>
            </div>
            <span id="usernameError" class="span-eror">
                O Usuário deve ser maior que 4 e menor que 15 caracteres.
            </span>
            <!-- a pattern é a REGEX para que tenha no minimo 3 letras 2 números e um simbolo na senha -->
            <div class="div-form">
                <label for="password" class="label">Entre com sua senha:</label>
                <input type="password" class="input" name="password" id="password" placeholder="Senha" required>
            </div>
            <span id="passwordError" class="span-eror">
                A senha deve conter ao menos 3 caracteres, 2 número e 1 simbolo.
            </span>

            <button type="submit" id="submitBtn" class="form-submit">Entrar</button>
        </form>
        <a href="/app/Views/register">Ainda não possui conta? Cadastre-se</a>
    </div>
<script src="/public/js/login/script.js"></script>
</body>
</html>