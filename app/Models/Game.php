<?php
require_once __DIR__ . '/Database.php';
class Game{
    private $totalWords =  320000;

    //colocar qtde para carregar de palavras em um jogo
    //function vai retornar um array de palavras
    public function loadRandomWords(int $count = 400):array{

        if($_SESSION['user']['language'] === "english"){
            $wordFilePath = __DIR__ . '/../../words.txt';
        }else{
            $wordFilePath = __DIR__ . '/../../palavras.txt';
        }
        $words = file($wordFilePath,FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if($words === false || empty($words)){
            return ['O arquivo de palavras não foi encontrado'];
        }

        $selectedWords = [];
        $totalAvaliable = count($words);

        for($i = 0;$i < $count; $i++){
            $index = mt_rand(0,$totalAvaliable - 1);
            $selectedWords[] = $words[$index];
        }

        return $selectedWords;
    }
}
?>