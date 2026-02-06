<?php
// Arquivo: processar_cadastro.php

// 1. INCLUI O ARQUIVO DE CONEXÃO
// Isso torna a variável $pdo (a conexão) disponível aqui.
require_once 'conexao.php';

// 2. RECEBE E SANITIZA OS DADOS DO FORMULÁRIO (Usando o array $_POST)
// É fundamental usar as chaves corretas (os atributos 'name' do seu formulário HTML)

// Note que estou usando filter_input para uma sanitização básica e segurança.
$nome_cliente = filter_input(INPUT_POST, 'nome_cliente', FILTER_SANITIZE_SPECIAL_CHARS);
$mesa_cliente = filter_input(INPUT_POST, 'mesa_cliente', FILTER_SANITIZE_NUMBER_INT);
$tel_cliente  = filter_input(INPUT_POST, 'telefone_cliente', FILTER_SANITIZE_SPECIAL_CHARS);

// Validação simples para garantir que os campos não estão vazios
if (empty($nome_cliente) || empty($mesa_cliente) || empty($tel_cliente)) {
    die("Erro: Por favor, preencha todos os campos do formulário.");
}


// 3. INSTRUÇÃO SQL PARA INSERÇÃO (Prepared Statement)
// Utilizamos '?' como placeholders para segurança (prevenção de SQL Injection).
$sql = "INSERT INTO clientes (Mesa_cliente, Nome_cliente, Telefone_cliente) 
        VALUES (?, ?, ?)";

// ... (código antes do try permanece igual) ...

try {
    // Prepara e executa a instrução INSERT
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$mesa_cliente, $nome_cliente, $tel_cliente]);

    $id_inserido = $pdo->lastInsertId();

    // === SOLUÇÃO: NENHUM HEADER. APENAS ENVIE UMA MENSAGEM DE SUCESSO. ===
    echo $id_inserido;
    exit(); 

} catch (\PDOException $e) {
    // ... (o bloco de erro permanece o mesmo que no debug) ...
    // Para o AJAX:
    http_response_code(500); 
    echo "Erro SQL/PDO: " . $e->getMessage(); 
    exit();
}
?>