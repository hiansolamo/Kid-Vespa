const botoes = document.querySelectorAll('.filtro');
const cards = document.querySelectorAll('.card');

function filtrar(categoria) {
    for (let i = 0; i < cards.length; i++) {
        const categoriaDoCard = cards[i].getAttribute('data-categoria');

        if (categoria === 'todos' || categoriaDoCard === categoria) {
            cards[i].style.display = 'block';
        } else {
            cards[i].style.display = 'none';
        }
    }
}

for (let i = 0; i < botoes.length; i++) {
    botoes[i].addEventListener('click', function () {
        for (let j = 0; j < botoes.length; j++) {
            botoes[j].classList.remove('ativo');
        }
        this.classList.add('ativo');

        filtrar(this.getAttribute('data-categoria'));
    });
}
