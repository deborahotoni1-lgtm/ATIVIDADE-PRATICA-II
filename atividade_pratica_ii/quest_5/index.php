<?php

function c_para_f($celsius) {
    return ($celsius * 9/5) + 32;
}

function f_para_c($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

$temperatura = readline("Digite a temperatura: ");
$conversao = readline("Digite 1 para converter para F. \n Digite 2 para converter para C.: ");

if ($conversao == "1") {
    $resultado = c_para_f($temperatura);
    echo "A temperatura {$temperatura} °C convertida é igual a {$resultado} °F\n";

} elseif ($conversao == "2") {
    $resultado = f_para_c($temperatura);
    echo "A temperatura {$temperatura} °F convertida é igual a {$resultado} °C\n";

} else {
    echo "Escala inválida!\n";
}
?>