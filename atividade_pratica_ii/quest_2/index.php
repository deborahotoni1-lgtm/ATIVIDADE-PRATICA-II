<?php
$num_usu = [];

for ($i = 1; $i <= 10; $i++) {
    $num_usu[] = readline("Digite 10 numeros: ");
}


$pares = [];
$impares = [];

foreach ($num_usu as $numeros) {
    if ($numeros % 2 == 0) {
        $pares[] = $numeros;
    } else {
        $impares[] = $numeros;
    }
}

    echo "\nPARES\n";
    foreach ($pares as $numeros){
        echo $numeros . "\n";
    }

    echo "\nIMPARES\n";
    foreach ($impares as $numeros){
        echo $numeros . "\n";
    }
    
 ?>