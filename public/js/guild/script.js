guildContainer = document.getElementById("guild_container");
fab = document.getElementById('fab');
tableContainer = document.getElementById('table-container');
exitBtn = document.getElementById('exit');

fab.addEventListener('click',function(){
    guildContainer.classList.add('active');
    tableContainer.classList.add('inactive');
});

exit.addEventListener('click',()=>{
    guildContainer.classList.remove('active');
    guildContainer.classList.add('inactive');

    tableContainer.classList.remove('inactive');
});