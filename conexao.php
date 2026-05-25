<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'agenda';

try {
    // Conexão PDO (não MySQLi)
    $pdo = new PDO("mysql:host=$host;dbname=$banco", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar banco se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $banco");
    $pdo->exec("USE $banco");
    
    // Criar tabela se não existir
    $sql = "CREATE TABLE IF NOT EXISTS contatos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        telefone VARCHAR(20) NOT NULL,
        data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    
} catch(PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>