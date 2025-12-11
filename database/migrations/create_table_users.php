<?php
require_once __DIR__ . '/../../app/Models/Database.php';

$conn = Database::getConnection();

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(12) NOT NULL,
    name VARCHAR (25) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    guild_id INTEGER,
    score FLOAT DEFAULT 0,
    guild_score FLOAT DEFAULT 0,
    language VARCHAR (25) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql)) {
    echo "Tabela 'users' criada com sucesso!";
} else {
    echo "Erro ao criar tabela: " . $conn->error;
}
?>