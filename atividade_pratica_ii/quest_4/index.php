<?php

$matriz1 = [];
$matriz2 = [];

echo "Digite os valores da primeira matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz1[$i][$j] = readline("Elemento [$i][$j]: ");
    }
}

echo "Digite os valores da segunda matriz:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz2[$i][$j] = readline("Elemento [$i][$j]: ");
    }
}

$resultado = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];

         echo str_pad($resultado[$i][$j], 5, " ", STR_PAD_LEFT);
    }
    echo "\n";
}
?>
