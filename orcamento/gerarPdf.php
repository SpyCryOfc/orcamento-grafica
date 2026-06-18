<?php

include "conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recupera os dados do formulário
    $escolha = $_POST['escolha'];

    $produtos = $_POST['produtos']; // Array de produtos
    $precos = $_POST['precos']; // Array de preços
    $quant = $_POST['quantidades']; // Array de quantidades

    $nomeCliente = $_POST['cliente'];
    $nomeResponsavel = $_POST['responsavel'];
    $numeroWhats = $_POST['whatsapp'];
    $endereco = $_POST['endereco'];
    $numeroEndereco = $_POST['numero-da-residencia'];
    $orcamentoData = $_POST['data-de-orcamento'];
    $bairro = $_POST['bairro'];
    $atendente = $_POST['atendente'];

    $obs = $_POST['observacao'];

    // Insere os dados gerais do orçamento
    $sqlOrcamento = "INSERT INTO orcamento (nomeCliente, nomeResponsavel, numeroWhats, endereco, numeroEndereco, orcamentoData, bairro, atendente, obs, escolha) 
                     VALUES ('$nomeCliente', '$nomeResponsavel', '$numeroWhats', '$endereco', '$numeroEndereco', '$orcamentoData', '$bairro', '$atendente', '$obs', '$escolha')";

    $cadastrarOrcamento = mysqli_query($conexao, $sqlOrcamento);

    if ($cadastrarOrcamento) {
        // Recupera o ID do orçamento inserido
        $orcamentoId = mysqli_insert_id($conexao);

        // Insere os itens do orçamento
        for ($i = 0; $i < count($produtos); $i++) {
            $produto = mysqli_real_escape_string($conexao, $produtos[$i]);
            $preco = floatval($precos[$i]);
            $quantidade = intval($quant[$i]);

            $sqlItem = "INSERT INTO itens_orcamento (orcamento_id, produto, preco, quantidade) 
                        VALUES ('$orcamentoId', '$produto', '$preco', '$quantidade')";

            $cadastrarItem = mysqli_query($conexao, $sqlItem);

            if (!$cadastrarItem) {
                echo "Erro ao inserir item: " . mysqli_error($conexao);
                break;
            }
        }

        // Redireciona para a página de detalhes do orçamento
        header("Location: orcamento.php?id=$orcamentoId");
        exit(); // Encerra o script para evitar execução adicional
    } else {
        echo "Erro ao inserir orçamento: " . mysqli_error($conexao);
    }
}

?>