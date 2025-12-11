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
        $language = "portuguese";
        $stmt = $this->conn->prepare("INSERT INTO users (username,name,email,password,language) VALUES (?, ?, ?, ?,?)");
        $stmt->bind_param("sssss", $username,$name,$email,$password,$language);
        return $stmt->execute();
    }

    public function findByUsername($username){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function findById($Id){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i",$Id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function findByUsernameOrEmail($username, $email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->bind_param("ss",$username,$email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function RegisterPoints($userID, $points) {
        $stmt = $this->conn->prepare("UPDATE users SET score = score + ? WHERE id = ?");
        $stmt-> bind_param("ii", $points, $userID);
        return $stmt->execute();
    }

    public function updateUserGuild($guild_id,$id){
        $stmt = $this->conn->prepare('UPDATE users SET guild_id = ? WHERE id = ?');
        $stmt->bind_param("ss",$guild_id,$id);
        return $stmt->execute();
    }

    public function updateUsername($userID,$username){
        $stmt = $this->conn->prepare('UPDATE users SET username = ? WHERE id = ?');
        $stmt->bind_param("ss",$username,$userID);
        return $stmt->execute();
    }

    public function updateUserLanguage($UserId,$language){
        $stmt = $this->conn->prepare('UPDATE users SET language = ? WHERE id = ?');
        $stmt->bind_param("ss",$language,$UserId);
        return $stmt->execute();
    }

    public function updatePassword($userID,$password){
        $stmt = $this->conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        $stmt->bind_param("ss",$password,$userID);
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

}