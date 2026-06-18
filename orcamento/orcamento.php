<?php
// Configurações do banco de dados
$host = 'localhost'; // Host do banco de dados
$usuario = 'root'; // Usuário do banco de dados
$senha = ''; // Senha do banco de dados
$banco = 'millord-orcamento'; // Nome do banco de dados

// Conecta ao banco de dados
$conexao = mysqli_connect($host, $usuario, $senha, $banco);

// Verifica se a conexão foi bem-sucedida
if (!$conexao) {
    die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
}

// Recupera o ID do orçamento da URL
if (isset($_GET['id'])) {
    $orcamentoId = intval($_GET['id']); // Converte para inteiro para segurança

    // Consulta para recuperar os dados do orçamento
    $sqlOrcamento = "SELECT * FROM orcamento WHERE id = $orcamentoId";
    $resultadoOrcamento = mysqli_query($conexao, $sqlOrcamento);

    // Verifica se a consulta retornou resultados
    if ($resultadoOrcamento && mysqli_num_rows($resultadoOrcamento) > 0) {
        $dadosOrcamento = mysqli_fetch_assoc($resultadoOrcamento);

        // Armazena os dados em variáveis
        $nomeCliente = $dadosOrcamento['nomeCliente'];
        $nomeResponsavel = $dadosOrcamento['nomeResponsavel'];
        $numeroWhats = $dadosOrcamento['numeroWhats'];
        $endereco = $dadosOrcamento['endereco'];
        $numeroEndereco = $dadosOrcamento['numeroEndereco'];
        $orcamentoData = $dadosOrcamento['orcamentoData'];
        $bairro = $dadosOrcamento['bairro'];
        $atendente = $dadosOrcamento['atendente'];
        $obs = $dadosOrcamento['obs'];
        $escolha = $dadosOrcamento['escolha'];

        // Consulta para recuperar os itens do orçamento
        $sqlItens = "SELECT * FROM itens_orcamento WHERE orcamento_id = $orcamentoId";
        $resultadoItens = mysqli_query($conexao, $sqlItens);

        // Verifica se a consulta retornou resultados
        if ($resultadoItens && mysqli_num_rows($resultadoItens) > 0) {
            $itensOrcamento = [];
            while ($item = mysqli_fetch_assoc($resultadoItens)) {
                $itensOrcamento[] = [
                    'produto' => $item['produto'],
                    'preco' => $item['preco'],
                    'quantidade' => $item['quantidade']
                ];
            }
        } else {
            echo "Nenhum item encontrado para este orçamento.";
        }
    } else {
        echo "Orçamento não encontrado.";
    }
} else {
    echo "ID do orçamento não fornecido.";
}

// Fecha a conexão com o banco de dados
mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Orçamento</title>
    <link rel="stylesheet" href="css/orcamento.css">
</head>
<body>
    <div class="container">
        <img class="logo" src="img/millord-sign.png" alt="">
        <header class="header">
            <h1>
                <div id="yellow-row"></div>
                <p><?php echo $escolha ?></p>
                <div><b id="order-number">Nº<?php echo $orcamentoId; ?></b></div>
            </h1>
        </header>

        <!-- Dados do Cliente -->
        <section class="client-data">
            <div class="client-data-title">
                <h2>DADOS DO CLIENTE</h2>
            </div>
            
            <form class="data-form" action="" method="post">
                <div class="form-group">
                    <label for="cliente">Cliente:</label>
                    <input type="text" name="cliente" id="cliente" value="<?php echo htmlspecialchars($nomeCliente); ?>">
                </div>
                
                <section class="double-form-group">
                    <div class="responsavel">
                        <label for="responsavel">Responsável:</label>
                        <input type="text" name="responsavel" id="responsavel" value="<?php echo htmlspecialchars($nomeResponsavel); ?>">
                    </div>
                    
                    <div class="whatsapp">
                        <label for="whatsapp">Whatsapp:</label>
                        <input type="text" name="whatsapp" id="whatsapp" value="<?php echo htmlspecialchars($numeroWhats); ?>">
                    </div>
                </section>
                
                <section class="double-form-group">
                    <div class="endereco">
                        <label for="endereco">Endereço:</label>
                        <input type="text" name="endereco" id="endereco" value="<?php echo htmlspecialchars($endereco); ?>">
                    </div>
                    
                    <div class="order-number">
                        <label for="numero">Nº:</label>
                        <input type="text" name="numero-pedido" id="numero" value="<?php echo htmlspecialchars($numeroEndereco); ?>">
                    </div>
                    
                    <div class="orcamento-data">
                        <label for="data">Data do orçamento:</label>
                        <input type="text" name="data" id="data" value="<?php echo htmlspecialchars($orcamentoData); ?>">
                    </div>
                </section>
                
                <section class="double-form-group">
                    <div class="bairro">
                        <label for="bairro">Bairro:</label>
                        <input type="text" name="bairro" id="bairro" value="<?php echo htmlspecialchars($bairro); ?>">
                    </div>
                    
                    <div class="atendente">
                        <label for="atendente">Atendente:</label>
                        <input type="text" name="atendente" id="atendente" value="<?php echo htmlspecialchars($atendente); ?>">
                    </div>
                </section>
                
            </form>
        </section>

        <!-- Dados do Pedido -->
        <section class="order-data">
            <div class="order-data-title">
                <h2>DADOS DO PEDIDO</h2>
            </div>
            <div class="subtitles">
                <p class="quant" style="width: 10%;">QUANT.</p>
                <p class="produto" style="width: 70%;">PRODUTO</p>
                <p class="total-title" style="width: 20%;">TOTAL</p>
            </div>
            <form class="order-form" method="post" action="">
                <?php if (!empty($itensOrcamento)): ?>
                    <?php foreach ($itensOrcamento as $item): ?>
                        <input style="width:10%;" type="number" name="quant" id="quant" value="<?php echo htmlspecialchars($item['quantidade']); ?>" readonly>
                        <input style="width: 70%;" type="text" name="produto" id="produto" value="<?php echo htmlspecialchars($item['produto']); ?>" readonly>
                        <label style="width: 20%;" for=""> R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?></label>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Nenhum item encontrado.</p>
                <?php endif; ?>
            </form>
        </section>
        <div class="total">
            <span>TOTAL: R$ <?php
                $totalGeral = 0;
                if (!empty($itensOrcamento)) {
                    foreach ($itensOrcamento as $item) {
                        $totalGeral += $item['preco'] * $item['quantidade'];
                    }
                }
                echo number_format($totalGeral, 2, ',', '.');
            ?></span>
        </div>
    </div>
</body>
</html>
