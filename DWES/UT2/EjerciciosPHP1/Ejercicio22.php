<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 22</title>
</head>
<body>
    <h1>Ejercicio 22</h1>

    <?php

    function estadisticas(array $numeros) {

        if (count($numeros) == 0) {
            throw new Exception("El array está vacío.");
        }

        $minimo = min($numeros);
        $maximo = max($numeros);
        $suma = array_sum($numeros);
        $media = $suma / count($numeros);

        return [
            "mínimo" => $minimo,
            "máximo" => $maximo,
            "suma" => $suma,
            "media" => $media
        ];
    }

    try {

        $resultado = estadisticas([10, 5, 20, 15]);

        foreach ($resultado as $clave => $valor) {
            echo $clave . ": " . $valor . "<br>";
        }

    } catch (Exception $e) {
        echo $e->getMessage();
    }

    ?>

</body>
</html>