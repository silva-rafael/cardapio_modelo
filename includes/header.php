<?php
// Incluir os dados aqui garante que a variável $nome_restaurante esteja disponível
require_once __DIR__ . '/../cardapio-data.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($nome_restaurante); ?></title>

    <!-- Bootstrap CSS (via CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (para o ícone do carrinho) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Nosso CSS customizado (DEVE VIR DEPOIS do Bootstrap) -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<header>
    <!-- Barra de Navegação -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="<?php echo htmlspecialchars($logotipo_url); ?>" alt="Logo de <?php echo htmlspecialchars($nome_restaurante); ?>" width="40" height="40" class="d-inline-block align-text-top me-2">
                <?php echo htmlspecialchars($nome_restaurante); ?>
            </a>
        </div>
    </nav>
</header>

<main class="container">
    <!-- O conteúdo principal (de index.php) será inserido aqui -->