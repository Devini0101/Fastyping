guildContainer = document.getElementById("guild_container");
fab = document.getElementById('fab');
tableContainer = document.getElementById('table-container');
exitBtn = document.getElementById('exit');
publicCheck = document.getElementById('public');
privateCheck = document.getElementById('private');
passwordInput = document.getElementById('password');
submitPassword = document.getElementById('submitPassword');
joinGuildDiv = document.getElementById('joinGuildDiv');
const privateJoinButtons = document.querySelectorAll('.btn-private-join');
const modalGuildIdInput = document.getElementById('modalGuildIdInput'); // O campo oculto
const closeModalBtn = document.getElementById('closeModalBtn'); // Novo botão para fechar o modal
//default checked
publicCheck.checked = true;
passwordInput.disabled = true;
passwordInput.removeAttribute('required');

fab.addEventListener('click',function(){
    guildContainer.classList.add('active');
    tableContainer.classList.add('inactive');
});

exit.addEventListener('click',()=>{
    guildContainer.classList.remove('active');
    guildContainer.classList.add('inactive');

    tableContainer.classList.remove('inactive');
});

publicCheck.addEventListener('click',()=>{
    privateCheck.checked = false;
    passwordInput.disabled = true;
    passwordInput.removeAttribute('required');
});
privateCheck.addEventListener('click',()=>{
    publicCheck.checked = false;
    privateCheck.checked = true;
    passwordInput.disabled = false;
    passwordInput.setAttribute('required');
});


privateJoinButtons.forEach(button => {
    button.addEventListener('click', (event) => {
        // Pega o ID da guilda do atributo data-guild-id do botão clicado
        const guildId = event.currentTarget.dataset.guildId;
        // Coloca o ID da guilda no campo oculto do modal para envio
        modalGuildIdInput.value = guildId;
        // Mostra o modal de senha
        joinGuildDiv.classList.remove('inactive');
        joinGuildDiv.classList.add('active'); // Use uma classe que adicione display: flex
    });
});


closeModalBtn.addEventListener('click', () => {
    joinGuildDiv.classList.remove('active');
    joinGuildDiv.classList.add('inactive');
    modalGuildIdInput.value = ''; // Limpa o ID da guilda por segurança
});