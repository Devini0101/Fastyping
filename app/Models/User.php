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
        $query = "INSERT INTO users (username,name,email,password) VALUES (:username, :name, :email, :password)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':username' => $username,
            ':name' => $name,
            ':email' => $email,
            ':password' => $password
        ]);
    }

    public function findByUsername($username){
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s",$username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}