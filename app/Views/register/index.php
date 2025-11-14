<?php
    require_once __DIR__ . "/../../Controllers/RegisterController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="/public/css/register/style.css">
</head>
<body>
    <h1>Realize seu Cadastro no Fastyping</h1>

    <div class="conteiner">
        <form method="POST" novalidate action="/app/Controllers/RegisterController.php" id="form">
            <!-- se tiver erro no form vai ser logado aq -->
            <?php
            session_start();
                if (isset($_SESSION['error'])) {
                echo "<p style='color:red;font-weight:bold;'>{$_SESSION['error']}</p>";
                unset($_SESSION['error']);
            } ?>
            <span class="tooltip" id="tooltip">
                Preencha os campos corretamente para podermos continuar !!
            </span>

            <div class="div-form">
                <label for="username" class="label">Entre com seu usuario:</label>
                <input type="text" name="username" id="username" placeholder="Usuário" min="4" max="12"  class="input" required>
            </div>

            <div class="div-form">
                <label for="name" class="label">Entre com seu primeiro nome:</label>
                <input type="text" name="name" id="name" placeholder="Nome" min="3" max="25"  class="input" required>
            </div>

            <div class="div-form">
                <label for="email" class="label">Entre com seu email:</label>
                <input type="email" name="email" id="email" placeholder="Email" min="5" max="50" class="input" required>
             <span class="error-message" id="emailError">
                O email deve estar no formato válido, contendo "@" e um prefixo
            </span>
            </div>

            <!-- a pattern é a REGEX para que tenha no minimo 3 letras 2 números e um simbolo na senha -->
            <div class="div-form">
                <label for="password" class="label">Entre com sua senha:</label>
                <input type="password" id="password" name="password" class="input" placeholder="Senha" required>
                <span class="error-message" id="passwordError">
                   A senha deve conter no mínimo 3 letras, 2 números e 1 símbolo.
               </span>
            </div>

            <div class="div-form">
                <label for="confirmPassword" class="label">Entre com sua senha novamente:</label>
                <input type="password" id="confirmPassword" name="confirm_password" class="input" placeholder="Confirmação de Senha" required>
                <span class="error-message" id="passwordConfirmError">
                   As senhas não estão idênticas
               </span>
            </div>

            <button type="submit" id="submitBtn">Registrar</button>
        </form>
    </div>
<script src="/public/js/register/script.js"></script>
</body>
</html>