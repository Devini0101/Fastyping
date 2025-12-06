const showPasswordBtn = document.getElementById('showPassword');
const passwordInput = document.getElementById('UsernameChangePassword');
const enablePasswordChangeBtn = document.getElementById('enablePasswordChangeBtn');
const passwordDiv = document.getElementById('passwordDiv');
const enableUserChangeBtn = document.getElementById('enableUserChangeBtn');
const UsernameInput = document.getElementById('UsernameChange');
const usernameDiv = document.getElementById('usernameDiv');

showPasswordBtn.addEventListener('click',(e)=>{
    e.preventDefault();
    if(passwordInput.getAttribute('type') === 'password'){
        passwordInput.setAttribute('type','text') ;
    }else{
        passwordInput.setAttribute('type','password')
    }
});

enablePasswordChangeBtn.addEventListener('click',(e)=>{
    e.preventDefault();
    passwordInput.toggleAttribute('disabled');

    if(passwordInput.getAttribute('type') === 'password'){
        passwordInput.setAttribute('type','text') ;
    }else{
        passwordInput.setAttribute('type','password')
    }
})

enableUserChangeBtn.addEventListener('click',(e)=>{
    e.preventDefault();
    UsernameInput.toggleAttribute('disabled');

    UsernameInput.classList.add('border','border-solid','border-green-500');
})

usernameDiv.addEventListener('blur',()=>{
    UsernameInput.setAttribute('disabled',true);
    UsernameInput.classList.remove('border','border-solid','border-green-500');
})

