<?php
require_once __DIR__ . '/./Database.php';
class Guild{
    private $conn;

    public function __construct(){
        //gets connection
       $this->conn = Database::getConnection();
    }

    public function create($name,$password){
        $stmt = $this->conn->prepare("INSERT INTO guild (guild_name,password) VALUES (?, ?);");
        $passwordCleaned = password_hash($password, PASSWORD_BCRYPT);
        $stmt->bind_param("ss", $name,$passwordCleaned);
        return $stmt->execute();
    }

    public function update($guildId,$newScore){
        $stmt = $this->conn->prepare("INSERT INTO guild(score) WHERE guild.id = ? VALUES ?;");
        $stmt->bind_param("ss",$guildId,$newScore);
        return $stmt->execute();
    }

    public function search($id,$name){
        $stmt = $this->conn->prepare("SELECT id, guild_name, score FROM guild G WHERE (G.id = ? OR G.guild_name = ?)
        AND (G.id IS NOT NULL OR G.guild_name IS NOT NULL);");

        $stmt->bind_param("ss", $id,$name);
        if ($stmt->execute()){
            $result = $stmt->get_result();
            // Busca todos os resultados como um array associativo
            // (e verifica se há resultados antes de retornar)
            if ($result->num_rows > 0) {
                return $result->fetch_all(MYSQLI_ASSOC);
            }
        }
        return [];
    }

    public function fetchAll(){
        $query = "SELECT * from guild ORDER BY score DESC, guild_name ASC";

        $stmt = $this->conn->prepare($query);
        if ($stmt->execute()){
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->fetch_all(MYSQLI_ASSOC);
            }
        }
        return [];
    }
}
?>