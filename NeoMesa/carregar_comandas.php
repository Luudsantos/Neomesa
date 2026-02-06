<?php
require_once 'conexao.php';

try {
    // Busca comandas + cliente
    $sql = "SELECT 
                c.ID_comanda,
                c.Data_comanda,
                cli.Nome_cliente,
                cli.Mesa_cliente,
                cli.Telefone_cliente
            FROM comandas c
            INNER JOIN clientes cli ON cli.ID_cliente = c.ID_cliente
            ORDER BY c.ID_comanda DESC";

    $stmt = $pdo->query($sql);
    $comandas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Buscar os itens para cada comanda
    foreach ($comandas as &$comanda) {
        $sql_itens = "SELECT 
                        ic.Quantidade,
                        ic.Observacoes,
                        p.Nome_produto
                      FROM itens_comanda ic
                      INNER JOIN produtos p ON p.ID_produto = ic.ID_produto
                      WHERE ic.ID_comanda = ?";
        
        $stmt_itens = $pdo->prepare($sql_itens);
        $stmt_itens->execute([$comanda['ID_comanda']]);
        $comanda['itens'] = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        "status" => "success",
        "comandas" => $comandas
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}