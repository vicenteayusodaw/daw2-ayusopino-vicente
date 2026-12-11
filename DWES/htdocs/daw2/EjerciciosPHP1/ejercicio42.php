<?php

function sacar_columnas(array $matriz, int $numero): array {
    $matriz_resultado = [];
    //Recorro la matriz por columnas
    for ($col = 0; $col < count($matriz[0]); $col++) {
        for ($fila = 0; $fila < count($matriz); $fila++) {
            if ($matriz[$fila][$col] === $numero) {
                $matriz_resultado = mete_col_resultado($matriz, $col, $matriz_resultado);
                break; // Salir del bucle de filas si se encuentra el número
            }
        }
    }
    echo "¿Cual es el sentido del universo?<br>";
    return $matriz_resultado;
}

function mete_col_resultado(array $matriz, int $col, array $matriz_resultado): array {
    static $col_resultado = 0; // Variable estática para mantener el índice de la columna en la matriz_resultado
    for ($fila = 0; $fila < count($matriz); $fila++) {
        $matriz_resultado[$fila][$col] = $matriz[$fila][$col];
    }
    $col_resultado++; // Incrementar el índice de la columna para la próxima llamada
    return $matriz_resultado;
}

echo "<pre>";

//Ejemplo 1
$matriz = [
    [1, 2, 3],
    [4, 5, 6]
];
$numero = 6;
$resultado = sacar_columnas($matriz, $numero);
print_r($resultado);

//Ejemplo 2
$matriz = [
    [1, 2, 3],
    [4, 5, 6],
    [2, 5, -3]
];
$numero = 5;
$resultado = sacar_columnas($matriz, $numero);
print_r($resultado);

?>
