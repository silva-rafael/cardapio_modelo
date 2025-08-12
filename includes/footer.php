</main> <!-- Fecha o <main> aberto no cabeçalho -->

<footer class="footer mt-auto py-3">
    <div class="container text-center">
        <span class="text-white">Desenvolvido com ❤️ por Seu Nome/Sua Empresa</span>
    </div>
</footer>

<!-- Botão Flutuante do Carrinho/Pedido -->
<div class="cart-fab">
    <!-- ESTE BOTÃO AGORA ABRE O MODAL -->
    <button id="open-cart-btn" class="btn btn-lg rounded-circle shadow-lg" type="button">
        <i class="bi bi-cart4"></i> <!-- Mudando ícone para carrinho -->
        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
            0
        </span>
    </button>
</div>



<!-- MODAL DO CARRINHO DE COMPRAS -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cartModalLabel">Meu Pedido</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Itens do carrinho serão inseridos aqui pelo JavaScript -->
        <div id="cart-items-list">
            <p>Seu carrinho está vazio.</p>
        </div>
      </div>
      <div class="modal-footer">
        <div class="w-100 d-flex justify-content-between align-items-center">
            <span class="fw-bold fs-5">Total: R$ <span id="cart-total">0,00</span></span>
            <button type="button" class="btn btn-success" id="send-order-btn">Enviar Pedido via WhatsApp</button>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- FIM DO MODAL -->


<!-- Váriavel PHP para ser usada no JavaScript -->
<script>
// ... (código existente) ...
</script>

<!-- Scripts JS -->


<!-- Váriavel PHP para ser usada no JavaScript -->
<script>
    const TELEFONE_WHATSAPP = "<?php echo htmlspecialchars($telefone_whatsapp); ?>";
</script>

<!-- Bootstrap JS (via CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Nosso Script JS -->
<script src="assets/js/script.js"></script>

</body>
</html>