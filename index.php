<?php require_once 'cardapio-data.php'; ?>
<?php require_once 'includes/header.php'; ?>

<div class="container mt-5">
    <!-- Seção de Destaque / Promoções -->
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Promoção do Dia!</h1>
            <p class="col-md-8 fs-4">Peça um X-Bacon Especial e ganhe uma porção de fritas. Aproveite!</p>
            <button class="btn btn-primary btn-lg" type="button">Ver Promoção</button>
        </div>
    </div>

    <!-- Loop pelas Categorias e Produtos -->
    <?php foreach ($categorias as $categoria => $produtos) : ?>
        <h2 class="mt-5 mb-3" id="categoria-<?php echo strtolower($categoria); ?>"><?php echo htmlspecialchars($categoria); ?></h2>
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php foreach ($produtos as $produto) : ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="<?php echo htmlspecialchars($produto['imagem']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($produto['nome']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($produto['descricao']); ?></p>
                            <p class="card-text fw-bold fs-5">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-success w-100 add-to-cart-btn"
                                data-id="<?php echo htmlspecialchars($produto['id']); ?>"
                                data-nome="<?php echo htmlspecialchars($produto['nome']); ?>"
                                data-preco="<?php echo $produto['preco']; ?>">
                                Adicionar ao Pedido
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

</div>

<!-- Botão Flutuante do Carrinho/Pedido -->
<div class="cart-fab">
    <button id="open-cart-btn" class="btn btn-primary btn-lg rounded-circle shadow">
        <i class="bi bi-cart4"></i> <!-- Ícone do Bootstrap Icons -->
        <span id="cart-count" class="badge bg-danger">0</span>
    </button>
</div>


<?php require_once 'includes/footer.php'; ?>