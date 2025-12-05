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

    public function RegisterPoints($username, $pontos) {
        $stmt = $this->conn->prepare("UPDATE TABLE USERS SET score = score +  ? WHERE username = ?");
        $stmt-> bind_param("is", $points, $username);
        return $stmt->execute();
    }   

}