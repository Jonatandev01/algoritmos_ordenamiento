<?php
// Algoritmo Bubble Sort para ordenar lista de números de forma descendente

function bubbleSortDesc(&$array) {
    $n = count($array);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($array[$j] < $array[$j + 1]) {
                $temp = $array[$j];
                $array[$j] = $array[$j + 1];
                $array[$j + 1] = $temp;
            }
        }
    }
}

// Lista con duplicados y negativos
$lista = [3, -1, 4, 4, 0, -2, 9, 1];
echo "Lista original: ";
print_r($lista);

bubbleSortDesc($lista);

echo "Lista ordenada (descendente con Bubble Sort): ";
print_r($lista);
?>