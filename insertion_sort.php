<?php
// Algoritmo Insertion Sort para ordenar lista de nombres en orden alfabético

function insertionSort(&$array) {
    $n = count($array);
    for ($i = 1; $i < $n; $i++) {
        $key = $array[$i];
        $j = $i - 1;

        while ($j >= 0 && strtolower($array[$j]) > strtolower($key)) {
            $array[$j + 1] = $array[$j];
            $j = $j - 1;
        }
        $array[$j + 1] = $key;
    }
}

// Lista de nombres
$nombres = ["Carlos", "Ana", "Pedro", "Beatriz", "andres"];
echo "Lista original: ";
print_r($nombres);

insertionSort($nombres);

echo "Lista ordenada (alfabéticamente con Insertion Sort): ";
print_r($nombres);
?>