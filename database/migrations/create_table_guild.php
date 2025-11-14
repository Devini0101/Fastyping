<?php
require_once __DIR__ . '/../../app/Models/Database.php';

$conn = Database::getConnection();

$sql = "CREATE TABLE IF NOT EXISTS guild (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guild_name VARCHAR(50) NOT NULL,
    score FLOAT DEFAULT 0,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql)) {
    echo "Tabela 'guild' criada com sucesso!";
} else {
    echo "Erro ao criar tabela: " . $conn->error;
}
?>