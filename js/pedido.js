const form = document.getElementById('formPedido');

function formatarReais(valor) {
    return 'R$ ' + valor.toFixed(2).replace('.', ',');
}

function mostrarErro(campo, idMensagem, texto) {
    campo.classList.add('campo-erro');
    campo.classList.remove('campo-ok');
    document.getElementById(idMensagem).innerHTML = texto;
}

function mostrarOk(campo, idMensagem) {
    campo.classList.remove('campo-erro');
    campo.classList.add('campo-ok');
    document.getElementById(idMensagem).innerHTML = '';
}

function limparTelefone(texto) {
    return texto.replace(/[^0-9]/g, '');
}

function lerValor(texto) {
    return parseFloat(texto.replace(/[^0-9,\.]/g, '').replace(',', '.'));
}

function ehEntrega() {
    return document.querySelector('input[name="tipo_entrega"]:checked').value === 'entrega';
}

function ehDinheiro() {
    return document.querySelector('input[name="forma_pagamento"]:checked').value === 'Dinheiro';
}

function calcularTotal() {
    const subtotal = parseFloat(form.getAttribute('data-subtotal'));
    const taxa = ehEntrega() ? parseFloat(form.getAttribute('data-taxa')) : 0;

    document.getElementById('valorTaxa').innerHTML = formatarReais(taxa);
    document.getElementById('valorTotal').innerHTML = formatarReais(subtotal + taxa);

    return subtotal + taxa;
}

function atualizarCampos() {
    document.getElementById('camposEntrega').style.display = ehEntrega() ? 'block' : 'none';
    document.getElementById('campoTroco').style.display = ehDinheiro() ? 'block' : 'none';
    calcularTotal();
}

function validarFormulario() {
    const campoNome = document.getElementById('nome');
    const campoTelefone = document.getElementById('telefone');
    const campoEndereco = document.getElementById('endereco');
    const campoTroco = document.getElementById('troco');
    let valido = true;

    if (campoNome.value.trim().length < 3) {
        mostrarErro(campoNome, 'erroNome', 'Digite seu nome (mínimo 3 letras).');
        valido = false;
    } else {
        mostrarOk(campoNome, 'erroNome');
    }

    const telefone = limparTelefone(campoTelefone.value);
    if (telefone.length < 10 || telefone.length > 11) {
        mostrarErro(campoTelefone, 'erroTelefone', 'Informe o telefone com DDD, por exemplo (62) 99999-0000.');
        valido = false;
    } else {
        mostrarOk(campoTelefone, 'erroTelefone');
    }

    if (ehEntrega() && campoEndereco.value.trim().length < 5) {
        mostrarErro(campoEndereco, 'erroEndereco', 'Informe o endereço de entrega.');
        valido = false;
    } else {
        mostrarOk(campoEndereco, 'erroEndereco');
    }

    if (ehDinheiro() && campoTroco.value.trim() !== '') {
        const troco = lerValor(campoTroco.value);
        if (isNaN(troco) || troco < calcularTotal()) {
            mostrarErro(campoTroco, 'erroTroco', 'O troco precisa ser maior que o total do pedido.');
            valido = false;
        } else {
            mostrarOk(campoTroco, 'erroTroco');
        }
    } else {
        mostrarOk(campoTroco, 'erroTroco');
    }

    return valido;
}

if (form) {
    form.setAttribute('novalidate', 'novalidate');
    form.addEventListener('change', atualizarCampos);

    form.addEventListener('submit', function (evento) {
        if (!validarFormulario()) {
            evento.preventDefault();
            return;
        }

        if (!confirm('Confirmar pedido no valor de ' + formatarReais(calcularTotal()) + '?')) {
            evento.preventDefault();
        }
    });

    atualizarCampos();
}
