<?php

// Configurações do Restaurante
$nome_restaurante = "Lanchonete do Zé (DEMO)";
$telefone_whatsapp = "5532998083600"; // Apenas números, com código do país e DDD
$logotipo_url = "assets/img/hamburger.jpg"; // Crie um logo fictício


// Itens do Cardápio
$categorias = [
    "Lanches" => [
        [
            "id" => "prod001", // <-- NOVO
            "nome" => "X-Burger Clássico",
            "descricao" => "Pão, hambúrguer de 150g, queijo, alface e tomate.",
            "preco" => 25.50,
            "imagem" => "assets/img/hamburger.jpg"
        ],
        [
            "id" => "prod002", // <-- NOVO
            "nome" => "X-Bacon Especial",
            "descricao" => "Pão, hambúrguer de 150g, queijo, fatias de bacon e molho da casa.",
            "preco" => 29.90,
            "imagem" => "assets/img/hamburger.jpg"
        ]
    ],
    "Bebidas" => [
        [
            "id" => "beb001", // <-- NOVO
            "nome" => "Refrigerante Lata",
            "descricao" => "Coca-Cola, Guaraná ou Soda.",
            "preco" => 6.00,
            "imagem" => "assets/img/refri.jpg"
        ],
        [
            "id" => "beb002", // <-- NOVO
            "nome" => "Suco Natural",
            "descricao" => "Laranja, Abacaxi ou Morango (500ml).",
            "preco" => 9.00,
            "imagem" => "assets/img/refri.jpg"
        ]
    ]
];