<?php
function fun_quadrado($lado) {
    return $lado * $lado;
}

function fun_retangulo($base, $altura) {
    return $base * $altura;
}

function fun_circulo($raio) {
    return pi() * $raio * $raio;
}

$figura = readline("Escolha a figura geométrica:\n 1 -Quadrado\n 2 -Retângulo\n 3 -Círculo\n" );

if ($figura == "1") {
    $lado = readline("Lado: ");
    echo "Área = " . fun_quadrado($lado) . "\n";

} elseif ($figura == "2") {
    $base = readline("Base: ");
    $altura = readline("Altura: ");
    echo "Área = " . fun_retangulo($base, $altura) . "\n";

} elseif ($figura == "3") {
    $raio = readline("Raio: ");
    echo "Área = " . fun_circulo($raio) . "\n";

} else {
    echo "Não corresponde a nenhuma figura!\n";
}
?>