<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 26</title>
</head>
<body>
    <h1>Ejercicio 26</h1>

    <?php

    function sumar_traza($matriz) {

        $suma = 0;

        for ($i = 0; $i < count($matriz); $i++) {

            if (!is_numeric($matriz[$i][$i])) {
                throw new Exception("Un elemento de la diagonal no es numérico.");
            }

            $suma = $suma + $matriz[$i][$i];
        }

        return $suma;
    }

    $matriz = [
        [1, 2, 3],
        [4, 5, 6],
        [7, 8, 9]
    ];

    try {
        echo "Suma de la diagonal: " . sumar_traza($matriz);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }

    ?>

</body>
</html>