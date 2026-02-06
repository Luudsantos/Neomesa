<?php
// Arquivo: processar_pedido.php (Atualizado para a estrutura real da tabela 'comandas')

header('Content-Type: application/json');

require_once 'conexao.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Recebe o corpo da requisição JSON
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Validação inicial
if (empty($data['mesa_cliente']) || empty($data['itens'])) {
    http_response_code(400); 
    echo json_encode(['status' => 'error', 'message' => 'Dados incompletos do pedido.']);
    exit();
}

$mesa_cliente = filter_var($data['mesa_cliente'], FILTER_SANITIZE_NUMBER_INT);
$itens_pedido = $data['itens'];
$id_cliente = null; // Variável que buscaremos

try {
    $id_cliente = filter_var($data['id_cliente'], FILTER_SANITIZE_NUMBER_INT);
    $mesa_cliente = filter_var($data['mesa_cliente'], FILTER_SANITIZE_NUMBER_INT);

    // Inicia transação
    $pdo->beginTransaction();

    // =========================================================
    // ETAPA 2: INSERIR NOVA COMANDA (TABLE: comandas)
    // Usando: ID_cliente e Data_comanda
    // =========================================================
    $sql_comanda = "INSERT INTO comandas (ID_cliente, Data_comanda) VALUES (?, NOW())";
    $stmt_comanda = $pdo->prepare($sql_comanda);
    $stmt_comanda->execute([$id_cliente]);
    
    $id_comanda = $pdo->lastInsertId();

    // =========================================================
    // ETAPA 3: INSERIR ITENS DO PEDIDO (TABLE: itens_comanda)
    // =========================================================
    $sql_item = "INSERT INTO itens_comanda (ID_comanda, ID_produto, Quantidade, Observacoes) 
                 VALUES (?, ?, ?, ?)";
    $stmt_item = $pdo->prepare($sql_item);

    foreach ($itens_pedido as $item) {
        $id_produto = filter_var($item['id_produto'], FILTER_SANITIZE_NUMBER_INT);
        $quantidade = filter_var($item['quantidade'], FILTER_SANITIZE_NUMBER_INT);
        $observacoes = filter_var($item['observacoes'], FILTER_SANITIZE_SPECIAL_CHARS);
        
        $stmt_item->execute([$id_comanda, $id_produto, $quantidade, $observacoes]);
        
        // A TRIGGER é ativada aqui.
    }

    $pdo->commit(); 

    // === RESPOSTA DE SUCESSO ===
    echo json_encode([
        'status' => 'success', 
        'message' => 'Pedido registrado com sucesso!', 
        'id_comanda' => $id_comanda
    ]);
    
} catch (\PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    http_response_code(500);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Falha na transação do pedido. SQL/PDO Error: ' . $e->getMessage()
    ]);
}

?>