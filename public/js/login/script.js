(function(){
const form = document.getElementById('form');
const username = document.getElementById('username');
const password = document.getElementById('password');
const passwordError = document.getElementById('passwordError');
const usernameError = document.getElementById('usernameError');
const regex = /^(?=.*[A-Za-z]{3,})(?=.*\d{2,})(?=.*[!@#$%^&*()_+\-={}\[\]:;\"'<>,.?/~`]).+$/;

function passwordValidate (){
    let passwordValue = password.value.trim();
    if(passwordValue === '') return false;
    const valid = regex.test(passwordValue);

    if(!valid){
        password.classList.remove('valid');
        password.classList.add('invalid');
        passwordError.classList.add('visible');
        return false;
    }else{
        password.classList.remove('invalid');
        password.classList.add('valid');
        passwordError.classList.remove('visible');
        return true;
    }
}

function usernameValidate(){
    let usrvalue = username.value.trim();
    let lenght = usrvalue.length;
    if(usrvalue === '' || (lenght < 2 || lenght > 15 ) ){
        username.classList.remove('valid');
        username.classList.add('invalid');
        usernameError.classList.add('visible');
        return false;
    }else{
        username.classList.remove('invalid');
        username.classList.add('valid');
        usernameError.classList.remove('visible');
        return true;
    }
}

password.addEventListener('input',passwordValidate);
username.addEventListener('input',usernameValidate);

form.addEventListener('submit',(e) =>{
    isPasswordvalid = passwordValidate();
    isUservalid = usernameValidate();

    if(!isPasswordvalid || !isUservalid ){
        e.preventDefault();
        return;
    }else{
        alert('sucessfully logged in')
    }

});
})();