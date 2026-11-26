const janela = document.getElementById('janelaProduto');
const janelaImagem = document.getElementById('janelaImagem');
const janelaNome = document.getElementById('janelaNome');
const janelaDescricao = document.getElementById('janelaDescricao');
const janelaPreco = document.getElementById('janelaPreco');
const janelaCodigo = document.getElementById('janelaCodigo');
const formJanela = document.getElementById('formJanela');
const grupoSabor = document.getElementById('grupoSabor');
const campoSabor = document.getElementById('janelaSabor');
const grupoAdicionais = document.getElementById('grupoAdicionais');
const checksAdicionais = document.querySelectorAll('#grupoAdicionais input[type="checkbox"]');
const campoQuantidade = document.getElementById('janelaQuantidade');
const botaoFechar = document.getElementById('fecharJanela');

let precoBase = 0;

function formatarReais(valor) {
    return 'R$ ' + valor.toFixed(2).replace('.', ',');
}

function atualizarPreco() {
    let precoUnitario = precoBase;

    for (let i = 0; i < checksAdicionais.length; i++) {
        if (checksAdicionais[i].checked) {
            precoUnitario = precoUnitario + parseFloat(checksAdicionais[i].getAttribute('data-preco'));
        }
    }

    let quantidade = parseInt(campoQuantidade.value);
    if (isNaN(quantidade) || quantidade < 1) {
        quantidade = 1;
    }

    janelaPreco.innerHTML = formatarReais(precoUnitario * quantidade);
}

function abrirProduto(card) {
    precoBase = parseFloat(card.getAttribute('data-preco'));

    janelaImagem.src = card.getAttribute('data-imagem');
    janelaImagem.alt = card.getAttribute('data-nome');
    janelaNome.innerHTML = card.getAttribute('data-nome');
    janelaDescricao.innerHTML = card.getAttribute('data-descricao');
    janelaCodigo.value = card.getAttribute('data-codigo');
    campoQuantidade.value = 1;
    document.getElementById('erroSabor').innerHTML = '';

    const sabores = card.getAttribute('data-sabores');
    campoSabor.innerHTML = '';
    if (sabores) {
        campoSabor.innerHTML = '<option value="">-- Escolha o sabor --</option>';
        const lista = sabores.split('|');
        for (let i = 0; i < lista.length; i++) {
            const opcao = document.createElement('option');
            opcao.value = lista[i];
            opcao.textContent = lista[i];
            campoSabor.appendChild(opcao);
        }
        grupoSabor.style.display = 'block';
        campoSabor.disabled = false;
    } else {
        grupoSabor.style.display = 'none';
        campoSabor.disabled = true;
    }

    const ehLanche = card.getAttribute('data-categoria') === 'lanche';
    grupoAdicionais.style.display = ehLanche ? 'block' : 'none';
    for (let i = 0; i < checksAdicionais.length; i++) {
        checksAdicionais[i].checked = false;
        checksAdicionais[i].disabled = !ehLanche;
    }

    atualizarPreco();
    janela.showModal();
}

const cardsProdutos = document.querySelectorAll('.card[data-codigo]');

for (let i = 0; i < cardsProdutos.length; i++) {
    cardsProdutos[i].addEventListener('click', function () {
        abrirProduto(this);
    });
}

formJanela.addEventListener('change', atualizarPreco);
formJanela.addEventListener('input', atualizarPreco);

formJanela.addEventListener('submit', function (evento) {
    if (!campoSabor.disabled && campoSabor.value === '') {
        evento.preventDefault();
        document.getElementById('erroSabor').innerHTML = 'Escolha um sabor.';
    }
});

botaoFechar.addEventListener('click', function () {
    janela.close();
});

janela.addEventListener('click', function (evento) {
    if (evento.target === janela) {
        janela.close();
    }
});
