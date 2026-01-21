<?php
// Calculadora simple
function sumar ($a, $b){
    return $a + $b;
}

function restar($a, $b){
    return $a - $b;
}

function multiplicar($a, $b){
    return $a * $b;
}

function dividir($a, $b){
    if ( $b == 0 ){
        return "Error: Division por cero";
    }
    return $a / $b;
}

echo "Calculadora iniciada\n";
