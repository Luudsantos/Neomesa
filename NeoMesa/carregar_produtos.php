<?php
require_once 'conexao.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $sql = "SELECT ID_produto, Nome_produto, Categoria, Estoque, Imagem, ImagemEsgotado 
            FROM produtos
            ORDER BY Categoria, Nome_produto";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "produtos" => $produtos
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "mensagem" => $e->getMessage()
    ]);
}