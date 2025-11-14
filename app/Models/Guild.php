<?php
require __DIR__ . '/./Database.php';
class Guild{
    private $conn;

    public function __construct(){
        //gets connection
       $this->conn = Database::getConnection();
    }

    public function create($username,$name,$email,$password){
    $stmt = $this->conn->prepare("INSERT INTO guild (name,maxamout,password,) VALUES (?, ?, ?)");
    $stmt->bind_param("ssss", $username,$name,$email,password_hash($password, PASSWORD_BCRYPT));
    return $stmt->execute();
    }

}
?>