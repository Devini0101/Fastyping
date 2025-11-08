<?php
$servername = "localhost";
$username = "root" ;
$password = "1234";
$dbname = "fastyping";

$conn = mysqli_connect($servername,$username,$password,$dbname,3306);
if(!$conn){
    die("Connnection failed" . mysqli_connect_error());
}

echo "deu bom!!";

$sql = "CREATE TABLE users (
    id int AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL,
    firstnamme VARCHAR(30) NOT NULL,
    email VARCHAR(50) NOT NULL,
    password varchar(50) not null,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table Users created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

mysqli_close($conn);
?>