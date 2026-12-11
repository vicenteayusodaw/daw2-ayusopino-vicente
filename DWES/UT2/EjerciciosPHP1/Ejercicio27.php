<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 27</title>
</head>
<body>
    <h1>Ejercicio 27</h1>

    <?php

    function totalizar($matriz) {

        $filas = count($matriz);
        $columnas = count($matriz[0]);

        $resultado = [];

        for ($i = 0; $i < $filas; $i++) {

            $sumaFila = 0;

            for ($j = 0; $j < $columnas; $j++) {

                if (!is_numeric($matriz[$i][$j])) {
                    throw new Exception("La matriz contiene un valor no numérico.");
                }

                $resultado[$i][$j] = $matriz[$i][$j];
                $sumaFila = $sumaFila + $matriz[$i][$j];
            }

            $resultado[$i][$columnas] = $sumaFila;
        }

        $filaTotales = [];

        for ($j = 0; $j < $columnas; $j++) {

            $sumaColumna = 0;

            for ($i = 0; $i < $filas; $i++) {
                $sumaColumna = $sumaColumna + $matriz[$i][$j];
            }

            $filaTotales[$j] = $sumaColumna;
        }

        $total = 0;

        for ($j = 0; $j < $columnas; $j++) {
            $total = $total + $filaTotales[$j];
        }

        $filaTotales[$columnas] = $total;

        $resultado[] = $filaTotales;

        return $resultado;
    }

    $matriz = [
        [1, 2, 3],
        [4, 5, 6],
        [7, 8, 9]
    ];

    try {

        $resultado = totalizar($matriz);

        echo "<table border='1'>";

        foreach ($resultado as $fila) {
            echo "<tr>";

            foreach ($fila as $dato) {
                echo "<td>$dato</td>";
            }

            echo "</tr>";
        }

        echo "</table>";

    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    ?>

</body>
</html>