<?php
$lista_frutas = [];

for ($i = 1; $i <= 5; $i++) {
    $lista_frutas[] = readline("Digite o nome de uma fruta: ");
}

sort($lista_frutas);


foreach ($lista_frutas as $nome_fruta) {
    echo $nome_fruta . "\n";
}

 ?>
