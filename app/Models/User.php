<?php
require_once __DIR__ . '/Database.php';
//classe User para ser chamada e interagir com o controller 
class User{
    private $conn;

    public function __construct(){
        //gets connection
        $this->conn = Database::getConnection();
    }

    public function create($username,$name,$email,$password){
        $stmt = $this->conn->prepare("INSERT INTO users (username,name,email,password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username,$name,$email,$password);
        return $stmt->execute();
    }

    public function findByUsername($username){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function findByUsernameOrEmail($username, $email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss",$username,$email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

<<<<<<< HEAD
    public function RegisterPoints($username, $pontos) {
        $stmt = $this->conn->prepare("UPDATE TABLE USERS SET score = score +  ? WHERE username = ?");
=======
public function RegisterPoints($username, $points) {
        $stmt = $this->conn->prepare("UPDATE users SET score = score + ? WHERE username = ?");
>>>>>>> 33a4bf3e53049e14662229732ff7087391afc678
        $stmt-> bind_param("is", $points, $username);
        return $stmt->execute();
    }   

<<<<<<< HEAD
=======
    public function updateUserGuild($guild_id,$id){
        $stmt = $this->conn->prepare('UPDATE users SET guild_id = ? WHERE id = ?');
        $stmt->bind_param("ss",$guild_id,$id);
        return $stmt->execute();
    }

    public function FetchAll(){
        $query = "SELECT * from users ORDER BY score DESC";

        $stmt = $this->conn->prepare($query);
        if ($stmt->execute()){
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                return $result->Fetch_all(MYSQLI_ASSOC);
            }
        }else{
        return [];
        }
    }

>>>>>>> 33a4bf3e53049e14662229732ff7087391afc678
}