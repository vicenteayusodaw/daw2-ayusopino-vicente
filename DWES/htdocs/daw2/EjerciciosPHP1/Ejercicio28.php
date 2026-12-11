<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 28</title>
</head>
<body>
    <h1>Ejercicio 28</h1>

    <?php

    function extraer($matriz, $coordenadas) {

        $filaInicial = $coordenadas[0][0];
        $columnaInicial = $coordenadas[0][1];

        $filaFinal = $coordenadas[1][0];
        $columnaFinal = $coordenadas[1][1];

        $filas = count($matriz);
        $columnas = count($matriz[0]);

        if ($filaInicial < 0 || $filaFinal >= $filas ||
            $columnaInicial < 0 || $columnaFinal >= $columnas) {

            throw new Exception("Las coordenadas están fuera de la matriz.");
        }

        if ($filaInicial > $filaFinal || $columnaInicial > $columnaFinal) {
            throw new Exception("Las coordenadas no son correctas.");
        }

        $resultado = [];

        for ($i = $filaInicial; $i <= $filaFinal; $i++) {

            $fila = [];

            for ($j = $columnaInicial; $j <= $columnaFinal; $j++) {
                $fila[] = $matriz[$i][$j];
            }

            $resultado[] = $fila;
        }

        return $resultado;
    }

    $matriz = [
        [1, 2, 3, 4, 5],
        [6, 7, 8, 9, 10],
        [11, 12, 13, 14, 15],
        [16, 17, 18, 19, 20]
    ];

    $coordenadas = [[0, 2], [2, 4]];

    try {

        $resultado = extraer($matriz, $coordenadas);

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