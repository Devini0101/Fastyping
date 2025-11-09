<?php
    require_once __DIR__ . "/../../Controllers/RegisterController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Realize seu Login no Fastyping</h1>
    <!-- se tiver erro no form vai ser logado aq -->
    <?php if (isset($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/app/Controllers/RegisterController.php" id="form">
        <div class="form-div">
            <label for="username" class="label">Entre com seu usuario:</label>
            <input type="text" name="username" placeholder="Usuário" min="4" max="12" required>
        </div>

        <div class="form-div">
            <label for="name" class="label">Entre com seu primeiro nome:</label>
            <input type="text" name="name" placeholder="Nome" min="3" max="25" required>
        </div>

        <div class="form-div">
            <label for="email" class="label">Entre com seu email:</label>
            <input type="email" name="email" placeholder="Email" min="5" max="50" required>
        </div>

        <!-- a pattern é a REGEX para que tenha no minimo 3 letras 2 números e um simbolo na senha -->
        <div class="form-div">
            <label for="password" class="label">Entre com sua senha:</label>
            <input type="password" id="password" name="password" pattern="^(?=(.*[A-Za-z]){3,})(?=(.*[0-9]){2,})(?=(.*[^A-Za-z0-9]){1,}).+$" placeholder="Senha" required>
        </div>

        <div class="form-div">
            <label for="confirm_password" class="label">Entre com sua senha novamente:</label>
            <input type="password" id="confirm_password" name="confirm_password" pattern="^(?=(.*[A-Za-z]){3,})(?=(.*[0-9]){2,})(?=(.*[^A-Za-z0-9]){1,}).+$" placeholder="Senha" required>
        </div>

        <small id="message"></small>

        <button type="submit" id="submitBtn">Registrar</button>
    </form>

<script>
const form = document.getElementById("form");
const message = document.getElementById('message');
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirmPassword');

form.addEventListener("submit",(e)=>{
    if(!validatePasswords){
        e.preventDefault();
    }else{
        alert("form submitted sucessfully");
    }
});

function validatePasswords() {
  if (!password.value || !confirmPassword.value) {
    message.textContent = "";
    submitBtn.disabled = true;
    return;
  }

  if (password.value === confirmPassword.value) {
    message.style.color = "green";
    submitBtn.disabled = false;
  } else {
    message.textContent = "Passwords do not match.";
    message.style.color = "red";
    submitBtn.disabled = true;
  }

  password.addEventListener('input', validatePasswords);
  confirmPassword.addEventListener('input', validatePasswords);
}
</script>
</body>
</html>