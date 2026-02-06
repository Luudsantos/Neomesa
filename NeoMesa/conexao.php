<?php
// conexao.php

$host = 'localhost';
$db   = 'banco_rodizio'; 
$user = 'root'; 
$pass = '';     
$charset = 'utf8mb4';

// --- 1. ADICIONE A VARIÁVEL DA PORTA AQUI ---
$port = '3306'; // <<<<< USE O NÚMERO DA PORTA QUE VOCÊ CONFIGUROU NO XAMPP

// --- 2. INCLUA A PORTA NA STRING DSN ---
// Adicionamos 'port=$port'
$dsn = "mysql:host=$host;dbname=$db;port=$port;charset=$charset"; 
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options); 
} catch (\PDOException $e) {
     // Mensagem de erro padrão para o usuário final
     die("Erro de Conexão: " . $e->getMessage());
}

?>
