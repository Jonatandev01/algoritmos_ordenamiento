<?php
// Algoritmo Merge Sort para ordenar lista de palabras alfabéticamente

function mergeSort($array) {
    if(count($array) <= 1) {
        return $array;
    }

    $mid = floor(count($array) / 2);
    $left = array_slice($array, 0, $mid);
    $right = array_slice($array, $mid);

    return merge(mergeSort($left), mergeSort($right));
}

function merge($left, $right) {
    $result = [];
    while(count($left) > 0 && count($right) > 0) {
        if(strtolower($left[0]) <= strtolower($right[0])) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    return array_merge($result, $left, $right);
}

// Lista de palabras
$palabras = ["manzana", "pera", "banana", "uva", "durazno"];
echo "Lista original: ";
print_r($palabras);

$ordenadas = mergeSort($palabras);

echo "Lista ordenada (alfabéticamente con Merge Sort): ";
print_r($ordenadas);
?>