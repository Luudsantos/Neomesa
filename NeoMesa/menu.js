let pedidoItens = {};

document.addEventListener("DOMContentLoaded", () => {
    modalQuantidade = document.getElementById('modal-quantidade');
    modalQuantidadeNome = document.getElementById('modal-quantidade-nome');
    inputQuantidade = document.getElementById('input-quantidade');
    observacoesInput = document.getElementById('observacoes');
    carregarProdutos();
});

function carregarProdutos() {

    fetch("carregar_produtos.php")
        .then(response => response.json())
        .then(data => {

            if (data.status === "success") {
                mostrarProdutos(data.produtos);
            } else {
                console.error("Erro:", data.mensagem);
            }

        })
        .catch(error => console.error("Erro:", error));
}

function mostrarProdutos(produtos) {

    const container = document.getElementById("lista-produtos");
    container.innerHTML = "";

    produtos.forEach(produto => {

        container.innerHTML += `
            <div class="card-produto">

                <img src="${produto.Imagem}" width="120">

                <h3>${produto.Nome_produto}</h3>

                <p>${produto.Categoria}</p>

                <button onclick="adicionarAoCarrinho('${produto.Nome_produto}')">
                    Adicionar
                </button>

            </div>
        `;
    });
}

function adicionarAoCarrinho(nome) {

    if (!pedidoItens[nome]) {
        pedidoItens[nome] = { quantidade: 1 };
    } else {
        pedidoItens[nome].quantidade++;
    }

    atualizarContadorCarrinho();
}
