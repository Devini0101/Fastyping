(function(){
const tooltip = document.getElementById("tooltip");
const name = document.getElementById("name");
const form = document.getElementById("form");
const password = document.getElementById("password");
const confirmPassword = document.getElementById("confirmPassword");
const passwordError = document.getElementById("passwordError");
const username = document.getElementById("username");
const email = document.getElementById("email");
const userError = document.getElementById("userError");
const emailError = document.getElementById("emailError");
const passwordConfirmError = document.getElementById("passwordConfirmError");
const regex = /^(?=.*[A-Za-z]{3,})(?=.*\d{2,})(?=.*[!@#$%^&*()_+\-={}\[\]:;\"'<>,.?/~`]).+$/;
const regexEmail = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

function validatePasswordLive() {
    const value = password.value.trim();
    const valid = regex.test(value);
    tooltip.classList.remove('visible');
    if(value === '') return false;
    if (!valid) {
      password.classList.add('invalid');
      passwordError.classList.add('visible');
      passwordError.textContent = 'Senha inválida: precisa ter 3 letras, 2 números e 1 símbolo.';
      return false;
    } else {
      password.classList.remove('invalid');
      passwordError.classList.remove('visible');
      password.classList.add('valid');
      return true;
    }
}
function validateEmail() {
    const value = email.value.trim();
    if (value === '') return false;
    tooltip.classList.remove('visible');
    const valid = regexEmail.test(value);
    if (!valid) {
        emailError.classList.add('visible');
        email.classList.add('invalid');
    } else {
        emailError.classList.remove('visible');
        email.classList.remove('invalid');
        email.classList.add('valid');
    }
    return valid;
}

function validateConfirmPassword() {
    const pass = password.value.trim();
    const confirm = confirmPassword.value.trim();
    if(pass === '') return false;
    tooltip.classList.remove('visible');
    const valid = (confirm === pass && regex.test(pass));

    if (!valid) {
        passwordConfirmError.classList.add('visible');
        confirmPassword.classList.add('invalid');
        confirmPassword.classList.remove('valid');
    } else {
        passwordConfirmError.classList.remove('visible');
        confirmPassword.classList.remove('invalid');
        confirmPassword.classList.add('valid');
    }

    return valid;
}

//validate inputs live
password.addEventListener('input', validatePasswordLive);
confirmPassword.addEventListener('input', validateConfirmPassword);
email.addEventListener('input', validateEmail);


  // no submit, impede envio se inválido e foca no campo
  form.addEventListener('submit', function(e){
    const isFilledName = name.value.trim() !== '';
    const isEmailValid = validateEmail();
    const isConfirmValid = validateConfirmPassword();
    const isPasswordValid = validatePasswordLive();
    const isUsernameFilled = username.value.trim() !== '';

    if(!isFilledName || !isEmailValid || !isConfirmValid || !isPasswordValid || !isUsernameFilled){
        e.preventDefault();
        tooltip.classList.add('visible');
        return;
    }
    // se valid, o formulário será submetido normalmente
    alert("form submitted sucessfully");
  });
})();
