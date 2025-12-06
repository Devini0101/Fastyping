const totalTimer = 60;
let words = JSON.parse(document.getElementById('palavras-data').textContent);
let remainingTime = totalTimer;
let score = 0;
let currentWordIndex = 0;
let currentCharIndex = 0;
let playing = false;

//DOM CONTENT
let displayDiv = document.getElementById('display');
let timerSpan = document.getElementById('timer');
const scoreSpan = document.getElementById('score');
let wordsGame = [];
function startGame(){
    renderWords();
    setInterval(updateTimer,1000);
}
//itera sobre cada indice do array q vem do controller criando um span com a palavra e seu devido indice
function renderWords() {
    displayDiv.innerHTML = '';
    let ind = 0;
    wordGame = [];
    wordsGame.length = 0;
    for (let index = 0; index < 5; index++) {

        let span = document.createElement('span');
        span.id = `word-${index}`;
        span.classList.add('light-text');

        ind = Math.floor(Math.random() * words.length);

        wordsGame.push(words[ind])

        // montar cada char
        words[ind].split('').forEach((char, indexC) => {
        
            const charSpan = document.createElement('span');
            charSpan.textContent = char;
            charSpan.id = `char-${index}-${indexC}`;
            console.log(charSpan.id);
            span.appendChild(charSpan);
        });

        console.log(words[ind]);
        //definir palavra atual
        if (index === currentWordIndex) {
            span.classList.add('currentWord');
        }

        // adicionar palavra no display
        displayDiv.appendChild(span);
    }
            console.log(wordsGame);

    // inicializa cursor
    updateCursor(currentWordIndex, currentCharIndex);
}


function updateCursor(currentWordIndex,currentCharIndex){
    document.querySelectorAll('.cursor').forEach(el => el.classList.remove('cursor')); //remove ao mudar de posição para só tenha 1

    const currentChar = document.getElementById(`char-${currentWordIndex}-${currentCharIndex}`);
    if(currentChar){
        currentChar.classList.add('cursor');
    }
}


function updateTimer(){
    if(remainingTime > 0){
        remainingTime--;
        timerSpan.textContent = remainingTime;
    }else{
        document.getElementById('concluedGame').style.display = block;
        document.getElementById('userscore').value = score;
        // window.location.href = 'https://fastyping.com/app/Views/game/endgame';
    }
}

function IncorrectChar(wordIndex) {
    const wordLength = wordsGame[wordIndex].length;

    for (let i = 0; i < wordLength; i++) {
        const charElement = document.getElementById(`char-${wordIndex}-${i}`);

        if (charElement && charElement.classList.contains('error')) {
            return true;
        }
    }
    return false;
}
/* Função de leitura via keydown por caracter */
document.addEventListener('keydown',(e)=>{
    if(remainingTime<=0) return;
    //se ainda não iniciou a digitação
    if(!playing){
        playing = true;
    }

    const pressedKey = e.key;
    const currentWordTarget = wordsGame[currentWordIndex];
    const currentCharTarget = currentWordTarget[currentCharIndex];
    const char = document.getElementById(`char-${currentWordIndex}-${currentCharIndex}`);
    const lastChar = document.getElementById(`char-${currentWordIndex}-${currentCharIndex-1}`)

    const excludedKeys = [
        'Shift', 'Control', 'Alt', 'Meta', 'CapsLock',
        'Tab', 'Enter', 'Escape', 'ArrowUp', 'ArrowDown',
        'ArrowLeft', 'ArrowRight', 'Insert', 'Home', 'End',
        'PageUp', 'PageDown', 'Delete', 'F1', 'F2', 'F3', 'F4',
        'F6', 'F7', 'F8', 'F9', 'F10', 'F11', 'F12','Dead'
    ];
    //DESCONSIDERA AS TECLAS QUE NÃO SEJAM DE CARACTERES
    if(excludedKeys.includes(pressedKey)){
        e.preventDefault();
        return;
    }
        console.log(pressedKey);
        console.log(currentWordTarget);
        console.log(currentCharTarget);
        console.log(char);
        //atualizar palavra se a tecla for espaço, avançar indx e zerar o char e aumentar a pontuação e marcar como correta a palra anterior
        if(pressedKey === ' ' || pressedKey.code === 32){
            e.preventDefault();
            console.log(currentCharIndex);
            console.log(currentWordTarget);
            if(currentCharIndex === currentWordTarget.length){
                if (IncorrectChar(currentWordIndex)) {
                    return;
                };
                const wordCorrected  = document.getElementById(`word-${currentWordIndex}`);
                wordCorrected.classList.add('correct');

                currentWordIndex++; //avança palavra e zera o caracter
                currentCharIndex = 0;
                //aumenta pontuação
                score++
                scoreSpan.textContent = score;
                //mover cursor
                if(currentWordIndex < wordsGame.length){
                    updateCursor(currentWordIndex,0);
                }else{
                    renderWords();
                    currentWordIndex = 0;
     //encerra por ter finalizado o arr de palavras
                }
            }
            return;
        }

        //correção ou seja backspace
        if(pressedKey === 'Backspace'){
            if(currentCharIndex > 0){
                currentCharIndex--;
                const charToFix = document.getElementById(`char-${currentWordIndex}-${currentCharIndex}`);
<<<<<<< HEAD
                charToFix.classList.remove('correct','error');
                updateCursor($currentWordIndex, currentCharIndex);
=======
                charToFix.classList.remove('correct','error', 'incorrect');
                updateCursor(currentWordIndex, currentCharIndex);
>>>>>>> 33a4bf3e53049e14662229732ff7087391afc678
            }
            return;
        }

        //verificação para prosseguir
        if(currentCharIndex < currentWordTarget.length ){

            if(pressedKey === currentCharTarget){
<<<<<<< HEAD
=======
                console.log(pressedKey);
                console.log(currentCharTarget);
>>>>>>> 33a4bf3e53049e14662229732ff7087391afc678
                char.classList.remove('error')
                char.classList.add('correct');
            }else{
                char.classList.remove('correct');
                char.classList.add('error');
            }
            currentCharIndex++;
            updateCursor(currentWordIndex,currentCharIndex);
        }

        
            // else {
            //     renderWords();
            //     currentCharIndex = 0;
            //     currentCharTarget = 0;
            //     currentWordIndex = 0;
            //     currentWordTarget = 0;
            // }
});

startGame();

