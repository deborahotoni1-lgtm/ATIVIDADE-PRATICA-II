<?php

$produtos = [
    ["nome" => "Arroz",    "quantidade" => 2, "preco" => 20.50],
    ["nome" => "Feijão",   "quantidade" => 3, "preco" => 7.30],
    ["nome" => "Macarrão", "quantidade" => 5, "preco" => 4.20],
    ["nome" => "Açúcar",   "quantidade" => 1, "preco" => 5.00]
];


echo str_pad("Produto", 15) . str_pad("Qtd", 8) . str_pad("Preço", 12) . "Total\n";
echo str_repeat("-", 50) . "\n";


foreach ($produtos as $produto) {
    echo str_pad($produto["nome"], 15);
    echo str_pad($produto["quantidade"], 8);
    echo str_pad("R$ " . $produto["preco"], 10);
    
      $total = $produto["quantidade"] * $produto["preco"];
    echo "R$ " . $total . "\n";
}
?>