function somente_numero(event){
    tecla = (window.event)?event.keyCode:e.which;

    if ((tecla >= 48 && tecla <= 57) || (tecla>=96 && tecla <= 105) || (tecla == 8) || (tecla == 37) || (tecla == 39) || (tecla == 46) ){
        return true;
    }
    else{
        return false;
    }

}

document.getElementById('addButton').addEventListener('click', function(event) {
    event.preventDefault();

    // Cria um novo elemento Produto do tipo text
    const novoProdutoLabel = document.createElement('label');
    novoProdutoLabel.textContent = 'Nome do Produto:';
    const novoProduto = document.createElement('input');

    novoProduto.type = 'text';
    novoProduto.className = 'produto';
    novoProduto.name = 'produto[]';
    novoProduto.placeholder = 'Digite o nome do produto';

    const novoPrecoLabel = document.createElement('label');
    novoPrecoLabel.textContent = 'Preço:';
    const novoPreco = document.createElement('input');
    novoPreco.type = 'text';
    novoPreco.className = 'preco';
    novoPreco.name = 'preco[]';
    novoPreco.placeholder = 'Digite o Valor';

    const novoQuantidadeLabel = document.createElement('label');
    novoQuantidadeLabel.textContent = 'Quant:';
    const novoQuantidade = document.createElement('input');
    
    novoQuantidade.type = 'number';
    novoQuantidade.className = 'quantidade';
    novoQuantidade.name = 'quantidade[]';
    novoQuantidade.placeholder = 'Digite a quantidade de produtos';
    novoQuantidade.min = '0';


    // Adiciona o novo Produto ao container
    document.getElementById('produtos').appendChild(novoProdutoLabel);
    document.getElementById('produtos').appendChild(novoProduto);

    document.getElementById('precos').appendChild(novoPrecoLabel);
    document.getElementById('precos').appendChild(novoPreco);

    document.getElementById('quantidades').appendChild(novoQuantidadeLabel);
    document.getElementById('quantidades').appendChild(novoQuantidade);
});

