<?php
require_once __DIR__ . '/Database.php';
//classe User para ser chamada e interagir com o controller 
class User{
    private $conn;

    public function __construct(){
        //gets connection
        $this->conn = Database::getConnection();
    }

    public function create($username,$firstname,$email,$password){
        $stmt = $this->conn->prepare("INSERT INTO users (username,firstname,email,password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username,$firstname,$email,password_hash($password, PASSWORD_BCRYPT));
        return $stmt->execute();
    }

    public function findByUsername($username){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}