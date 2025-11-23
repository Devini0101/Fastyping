<?php
require_once __DIR__ . '/./Database.php';
class Guild{
    private $conn;

    public function __construct(){
        //gets connection
       $this->conn = Database::getConnection();
    }

    public function create($name,$password){
        if($password !== NULL){
            $stmt = $this->conn->prepare("INSERT INTO guild (guild_name,password,public) VALUES (?, ?, ?);");
            $passwordCleaned = password_hash($password, PASSWORD_BCRYPT);
            $public = 0;
            $stmt->bind_param("ssi", $name,$passwordCleaned,$public);
        }else{
            $stmt = $this->conn->prepare("INSERT INTO guild (guild_name,password) VALUES (?, ?);");
            $passwordCleaned = NULL;
            $public = 1;
            $stmt->bind_param("ss", $name,$passwordCleaned);
        }

        return $stmt->execute();
    }

    public function update($guildId,$newScore){
        $stmt = $this->conn->prepare("INSERT INTO guild(score) WHERE guild.id = ? VALUES ?;");
        $stmt->bind_param("ss",$guildId,$newScore);
        return $stmt->execute();
    }

    public function search($id){
        $stmt = $this->conn->prepare("SELECT * FROM guild WHERE id = ?;");

        $stmt->bind_param("s", $id);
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

    public function completeSearch($id,$name){
        $stmt = $this->conn->prepare("SELECT * FROM guild G WHERE (G.id = ? OR G.guild_name = ?)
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

    public function insertUser($guildId){
        $stmt = $this->conn->prepare("UPDATE guild set guild_members = guild_members + 1 WHERE id = ? ");
        $stmt->bind_param("s", $guildId);
        return $stmt->execute();
    }

    public function removeUser($guildId,$user_id){
        $this->conn->begin_transaction();
        $success = true;

        try{
            $stmt1 = $this->conn->prepare("UPDATE guild SET guild_members = guild_members - 1 WHERE id = ?");
            $stmt1->bind_param("i", $guildId);
            $success = $stmt1->execute();
            $stmt1->close();

            if(!$success){
                throw new Exception('Failed to Update guild members');
            }

            $stmt2 = $this->conn->prepare("UPDATE users SET guild_id = NULL WHERE id = ?");
            $stmt2->bind_param("i", $user_id);
            $success = $stmt2->execute();
            $stmt2->close();

            if(!$success){
                throw new Exception('Failed to set User Guild id to NULL');
            }
            // if it aint no exception, finishes query
            $this->conn->commit();
            return true;

        }catch(Exception $e){
            //if any exception is captured rollback all actions
            $this->conn->rollback();
            return false;
        }
    }

    public function fetchGuildUsers($guildId){
        $stmt = $this->conn->prepare("SELECT id, username, score from users WHERE guild_id = ? ORDER BY score;");
        $stmt->bind_param("s",$guildId);
        if($stmt->execute()){
            $result = $stmt->get_result();
            if($result->num_rows > 0){
                return $result->fetch_all(MYSQLI_ASSOC);
            }
        }
        return []; //return empty array because theres nothing returned in the query
    }
}
?>