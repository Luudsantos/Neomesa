<?php
/**
 * Arquivo: diagnostico_sistema.php
 * Testa todos os componentes do sistema NeoMesa
 */

// Configurar exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico do Sistema NeoMesa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .teste {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            border-left: 4px solid #ccc;
        }
        .sucesso {
            border-left-color: #4CAF50;
            background: #e8f5e9;
        }
        .erro {
            border-left-color: #f44336;
            background: #ffebee;
        }
        .aviso {
            border-left-color: #ff9800;
            background: #fff3e0;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        h2 {
            color: #666;
            margin-top: 30px;
        }
        code {
            background: #f0f0f0;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: monospace;
        }
        pre {
            background: #f0f0f0;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h1>🔍 Diagnóstico do Sistema NeoMesa</h1>
    
    <?php
    // ========================================
    // TESTE 1: INFORMAÇÕES DO PHP
    // ========================================
    echo "<h2>1. Informações do PHP</h2>";
    echo "<div class='teste sucesso'>";
    echo "<strong>✅ Versão do PHP:</strong> " . phpversion() . "<br>";
    echo "<strong>Sistema Operacional:</strong> " . PHP_OS . "<br>";
    echo "<strong>Servidor:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
    echo "</div>";
    
    // ========================================
    // TESTE 2: EXTENSÕES DO PHP
    // ========================================
    echo "<h2>2. Extensões Necessárias</h2>";
    
    $extensoes = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
    foreach ($extensoes as $ext) {
        if (extension_loaded($ext)) {
            echo "<div class='teste sucesso'>✅ <strong>$ext:</strong> Instalado</div>";
        } else {
            echo "<div class='teste erro'>❌ <strong>$ext:</strong> NÃO instalado</div>";
        }
    }
    
    // ========================================
    // TESTE 3: ARQUIVOS NECESSÁRIOS
    // ========================================
    echo "<h2>3. Arquivos do Sistema</h2>";
    
    $arquivos = [
        'conexao.php',
        'processar_cadastro.php',
        'processar_pedido.php',
        'carregar_produtos.php',
        'menu.html',
        'cadastro.html'
    ];
    
    foreach ($arquivos as $arquivo) {
        if (file_exists($arquivo)) {
            echo "<div class='teste sucesso'>✅ <strong>$arquivo:</strong> Encontrado</div>";
        } else {
            echo "<div class='teste erro'>❌ <strong>$arquivo:</strong> NÃO encontrado</div>";
        }
    }
    
    // ========================================
    // TESTE 4: CONEXÃO COM O BANCO
    // ========================================
    echo "<h2>4. Conexão com o Banco de Dados</h2>";
    
    $host = 'localhost';
    $db = 'banco_rodizio';
    $user = 'root';
    $pass = '';
    
    // Teste 4.1: Conexão sem especificar banco
    echo "<div class='teste'>";
    echo "<strong>Testando conexão com MySQL (sem banco específico)...</strong><br>";
    try {
        $pdo_test = new PDO("mysql:host=$host", $user, $pass);
        echo "<span style='color:green;'>✅ Conectado ao MySQL com sucesso!</span><br>";
        echo "Servidor: " . $pdo_test->getAttribute(PDO::ATTR_SERVER_VERSION) . "<br>";
    } catch (PDOException $e) {
        echo "<span style='color:red;'>❌ Erro: " . $e->getMessage() . "</span><br>";
    }
    echo "</div>";
    
    // Teste 4.2: Verificar se o banco existe
    echo "<div class='teste'>";
    echo "<strong>Verificando se o banco '$db' existe...</strong><br>";
    try {
        $pdo_test = new PDO("mysql:host=$host", $user, $pass);
        $stmt = $pdo_test->query("SHOW DATABASES LIKE '$db'");
        $result = $stmt->fetch();
        
        if ($result) {
            echo "<span style='color:green;'>✅ Banco de dados '$db' encontrado!</span><br>";
        } else {
            echo "<span style='color:red;'>❌ Banco de dados '$db' NÃO existe!</span><br>";
            echo "<p><strong>Solução:</strong> Execute o arquivo <code>banco_rodizio.sql</code> no phpMyAdmin</p>";
        }
    } catch (PDOException $e) {
        echo "<span style='color:red;'>❌ Erro: " . $e->getMessage() . "</span><br>";
    }
    echo "</div>";
    
    // Teste 4.3: Conectar ao banco específico
    echo "<div class='teste'>";
    echo "<strong>Testando conexão com o banco '$db'...</strong><br>";
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<span style='color:green;'>✅ Conectado ao banco '$db' com sucesso!</span><br>";
    } catch (PDOException $e) {
        echo "<span style='color:red;'>❌ Erro: " . $e->getMessage() . "</span><br>";
    }
    echo "</div>";
    
    // ========================================
    // TESTE 5: TABELAS DO BANCO
    // ========================================
    if (isset($pdo)) {
        echo "<h2>5. Tabelas do Banco de Dados</h2>";
        
        try {
            $stmt = $pdo->query("SHOW TABLES");
            $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (count($tabelas) > 0) {
                echo "<div class='teste sucesso'>";
                echo "<strong>✅ Tabelas encontradas:</strong><br>";
                echo "<ul>";
                foreach ($tabelas as $tabela) {
                    echo "<li>$tabela</li>";
                }
                echo "</ul>";
                echo "</div>";
            } else {
                echo "<div class='teste erro'>";
                echo "❌ Nenhuma tabela encontrada no banco!<br>";
                echo "<strong>Solução:</strong> Execute o arquivo <code>banco_rodizio.sql</code>";
                echo "</div>";
            }
            
            // Verificar tabelas específicas
            $tabelas_necessarias = ['clientes', 'comandas', 'produtos', 'itens_comanda'];
            foreach ($tabelas_necessarias as $tabela) {
                if (in_array($tabela, $tabelas)) {
                    echo "<div class='teste sucesso'>✅ Tabela <strong>$tabela:</strong> OK</div>";
                } else {
                    echo "<div class='teste erro'>❌ Tabela <strong>$tabela:</strong> NÃO encontrada</div>";
                }
            }
            
        } catch (PDOException $e) {
            echo "<div class='teste erro'>❌ Erro ao listar tabelas: " . $e->getMessage() . "</div>";
        }
        
        // ========================================
        // TESTE 6: DADOS NAS TABELAS
        // ========================================
        echo "<h2>6. Dados nas Tabelas</h2>";
        
        try {
            // Contar produtos
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM produtos");
            $result = $stmt->fetch();
            echo "<div class='teste " . ($result['total'] > 0 ? 'sucesso' : 'aviso') . "'>";
            echo "<strong>Produtos:</strong> " . $result['total'] . " itens cadastrados";
            echo "</div>";
            
            // Contar clientes
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes");
            $result = $stmt->fetch();
            echo "<div class='teste " . ($result['total'] > 0 ? 'sucesso' : 'aviso') . "'>";
            echo "<strong>Clientes:</strong> " . $result['total'] . " cadastrados";
            echo "</div>";
            
            // Contar comandas
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM comandas");
            $result = $stmt->fetch();
            echo "<div class='teste " . ($result['total'] > 0 ? 'sucesso' : 'aviso') . "'>";
            echo "<strong>Comandas:</strong> " . $result['total'] . " registradas";
            echo "</div>";
            
        } catch (PDOException $e) {
            echo "<div class='teste erro'>❌ Erro ao contar dados: " . $e->getMessage() . "</div>";
        }
        
        // ========================================
        // TESTE 7: TESTAR CADASTRO
        // ========================================
        echo "<h2>7. Teste de Cadastro</h2>";
        
        echo "<div class='teste'>";
        echo "<strong>Tentando cadastrar cliente de teste...</strong><br>";
        
        try {
            $sql = "INSERT INTO clientes (Mesa_cliente, Nome_cliente, Telefone_cliente) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([999, 'Teste Diagnóstico', '00000000000']);
            
            $id = $pdo->lastInsertId();
            
            echo "<span style='color:green;'>✅ Cliente de teste cadastrado com sucesso! ID: $id</span><br>";
            
            // Deletar o cliente de teste
            $pdo->query("DELETE FROM clientes WHERE ID_cliente = $id");
            echo "<span style='color:blue;'>ℹ️ Cliente de teste removido.</span><br>";
            
        } catch (PDOException $e) {
            echo "<span style='color:red;'>❌ Erro ao cadastrar: " . $e->getMessage() . "</span><br>";
        }
        echo "</div>";
    }
    
    // ========================================
    // TESTE 8: ARQUIVO CONEXAO.PHP
    // ========================================
    echo "<h2>8. Conteúdo do arquivo conexao.php</h2>";
    
    if (file_exists('conexao.php')) {
        echo "<div class='teste'>";
        echo "<strong>Conteúdo atual:</strong>";
        echo "<pre>" . htmlspecialchars(file_get_contents('conexao.php')) . "</pre>";
        echo "</div>";
    }
    
    // ========================================
    // RESUMO E RECOMENDAÇÕES
    // ========================================
    echo "<h2>📋 Resumo e Recomendações</h2>";
    
    echo "<div class='teste aviso'>";
    echo "<strong>Para corrigir problemas:</strong><br><br>";
    echo "1. Se o MySQL não conecta: Verifique se está rodando no XAMPP (deve estar verde)<br>";
    echo "2. Se o banco não existe: Execute <code>banco_rodizio.sql</code> no phpMyAdmin<br>";
    echo "3. Se as tabelas não existem: Execute novamente o arquivo SQL<br>";
    echo "4. Se os produtos estão vazios: O SQL já cadastra 20 produtos automaticamente<br>";
    echo "5. Verifique se o arquivo <code>conexao.php</code> tem a porta correta (remova a porta ou use 3306)<br>";
    echo "</div>";
    
    ?>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="cadastro.html" style="display: inline-block; background: #cd5a13; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px;">
            Voltar para o Cadastro
        </a>
    </div>
</body>
</html>