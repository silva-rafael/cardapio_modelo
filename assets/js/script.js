document.addEventListener('DOMContentLoaded', () => {

    // --- VARIÁVEIS GLOBAIS ---
    let carrinho = []; // Array que armazena os produtos no carrinho
    const produtos = {}; // Objeto para acesso rápido aos detalhes dos produtos

    // --- SELETORES DO DOM ---
    const contadorCarrinho = document.getElementById('cart-count');
    const listaItensCarrinho = document.getElementById('cart-items-list');
    const totalCarrinhoSpan = document.getElementById('cart-total');
    const btnAbrirCarrinho = document.getElementById('open-cart-btn');
    const btnEnviarPedido = document.getElementById('send-order-btn');
    const modalCarrinho = new bootstrap.Modal(document.getElementById('cartModal'));

    // --- FUNÇÕES ---

    // 1. Função para buscar os produtos do HTML e armazenar para acesso rápido
    const mapearProdutos = () => {
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            const id = btn.dataset.id;
            produtos[id] = {
                id: id,
                nome: btn.dataset.nome,
                preco: parseFloat(btn.dataset.preco)
            };
        });
    };

    // 2. Função para adicionar um item ao carrinho
    const adicionarAoCarrinho = (idProduto) => {
        const itemExistente = carrinho.find(item => item.id === idProduto);

        if (itemExistente) {
            // Se o item já existe, apenas incrementa a quantidade
            itemExistente.qtd++;
        } else {
            // Se é um item novo, adiciona ao carrinho com quantidade 1
            carrinho.push({ ...produtos[idProduto], qtd: 1 });
        }
        
        renderizarCarrinho();
        // Feedback visual
        const botao = document.querySelector(`.add-to-cart-btn[data-id="${idProduto}"]`);
        botao.innerHTML = '<i class="bi bi-check-lg"></i> Adicionado';
        setTimeout(() => {
            botao.innerHTML = 'Adicionar ao Pedido';
        }, 1500);
    };

    // 3. Função para renderizar/desenhar o carrinho na tela (dentro do modal)
    const renderizarCarrinho = () => {
        // Limpa o conteúdo anterior
        listaItensCarrinho.innerHTML = "";

        if (carrinho.length === 0) {
            listaItensCarrinho.innerHTML = "<p>Seu carrinho está vazio.</p>";
            totalCarrinhoSpan.textContent = "0,00";
            contadorCarrinho.textContent = "0";
            return;
        }

        let total = 0;
        let totalItens = 0;

        carrinho.forEach(item => {
            const subtotal = item.preco * item.qtd;
            total += subtotal;
            totalItens += item.qtd;

            const itemHTML = `
                <div class="cart-item d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <p class="fw-bold mb-0">${item.nome}</p>
                        <p class="text-muted small">R$ ${item.preco.toFixed(2).replace('.', ',')} x ${item.qtd}</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="fw-bold me-3">R$ ${subtotal.toFixed(2).replace('.', ',')}</span>
                        <button class="btn btn-sm btn-outline-secondary btn-diminuir" data-id="${item.id}">-</button>
                        <span class="mx-2">${item.qtd}</span>
                        <button class="btn btn-sm btn-outline-secondary btn-aumentar" data-id="${item.id}">+</button>
                        <button class="btn btn-sm btn-danger ms-3 btn-remover" data-id="${item.id}"><i class="bi bi-trash"></i></button>
                    </div>
                </div>
            `;
            listaItensCarrinho.innerHTML += itemHTML;
        });

        totalCarrinhoSpan.textContent = total.toFixed(2).replace('.', ',');
        contadorCarrinho.textContent = totalItens;
    };
    
    // 4. Função para manipular cliques dentro do carrinho (aumentar, diminuir, remover)
    const manipularCarrinho = (evento) => {
        const target = evento.target;
        const id = target.closest('button')?.dataset.id;

        if (!id) return;

        const itemIndex = carrinho.findIndex(item => item.id === id);
        if (itemIndex === -1) return;

        if (target.classList.contains('btn-aumentar')) {
            carrinho[itemIndex].qtd++;
        } else if (target.classList.contains('btn-diminuir')) {
            carrinho[itemIndex].qtd--;
            if (carrinho[itemIndex].qtd <= 0) {
                carrinho.splice(itemIndex, 1); // Remove se a quantidade for 0 ou menos
            }
        } else if (target.classList.contains('btn-remover')) {
            carrinho.splice(itemIndex, 1); // Remove o item do carrinho
        }
        
        renderizarCarrinho();
    };

    // 5. Função para finalizar o pedido e gerar a mensagem do WhatsApp
    const enviarPedido = () => {
        if (carrinho.length === 0) {
            alert('Seu carrinho está vazio!');
            return;
        }

        let total = 0;
        let mensagem = 'Olá! Gostaria de fazer o seguinte pedido:\n\n';

        carrinho.forEach(item => {
            mensagem += `*${item.qtd}x* ${item.nome}\n`;
            total += item.preco * item.qtd;
        });

        mensagem += `\n*Total:* R$ ${total.toFixed(2).replace('.', ',')}`;

        const mensagemCodificada = encodeURIComponent(mensagem);
        const urlWhatsapp = `https://api.whatsapp.com/send?phone=${TELEFONE_WHATSAPP}&text=${mensagemCodificada}`;
        
        window.open(urlWhatsapp, '_blank');
    };

    // --- EVENT LISTENERS ---
    
    // Mapeia os produtos quando a página carrega
    mapearProdutos();

    // Adiciona o listener para todos os botões "Adicionar ao Pedido"
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', () => adicionarAoCarrinho(btn.dataset.id));
    });

    // Listener para abrir o modal do carrinho
    btnAbrirCarrinho.addEventListener('click', () => {
        renderizarCarrinho();
        modalCarrinho.show();
    });

    // Listener para os botões dentro do carrinho (usando delegação de eventos)
    listaItensCarrinho.addEventListener('click', manipularCarrinho);

    // Listener para o botão de enviar pedido
    btnEnviarPedido.addEventListener('click', enviarPedido);
});