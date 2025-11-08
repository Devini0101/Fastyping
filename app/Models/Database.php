<?php
class Database{
    private static $conn;

    //imutável!!
    private static function getConnection(){
        if(!self::$conn){
            self::$conn = new mysqli("localhost","root","1234","fastyping",3306);
            if (self::$conn->connect_error) {
                die("Erro ao conectar: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }
}
?>