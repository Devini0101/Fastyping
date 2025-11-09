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
    <?php if (isset($_SESSION['error'])): ?>
    <p class="error-message"><?= htmlspecialchars($_SESSION['error']); ?></p>
    <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="POST" action="/app/Controllers/LoginController.php?a=login">
        <div class="form-div">
            <label for="username" class="label">Entre com seu user:</label>
            <input type="text" name="username" placeholder="Usuário" min="4" max="12" required>
        </div>
        <!-- a pattern é a REGEX para que tenha no minimo 3 letras 2 números e um simbolo na senha -->
        <div class="form-div">
            <label for="password" class="label">Entre com sua senha:</label>
            <input type="password" name="password" pattern="^(?=(.*[A-Za-z]){3,})(?=(.*[0-9]){2,})(?=(.*[^A-Za-z0-9]){1,}).+$" placeholder="Senha" required>
        </div>

        <button type="submit" class="form-submit">Entrar</button>
    </form>
    <a href="/app/Views/register">Ainda não possui conta? Cadastre-se</a>
</body>
</html>