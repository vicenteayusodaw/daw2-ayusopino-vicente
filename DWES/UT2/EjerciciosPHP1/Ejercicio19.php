<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 19</title>
</head>
<body>
    <h1>Ejercicio 19</h1>

    <?php

    $contador = 0;

    function incrementar() {
        global $contador;
        $contador++;
    }

    incrementar();
    incrementar();
    incrementar();

    echo "Contador global: " . $contador . "<br>";

    function contarLlamadas() {
        static $veces = 0;
        $veces++;

        return $veces;
    }

    echo "Primera llamada: " . contarLlamadas() . "<br>";
    echo "Segunda llamada: " . contarLlamadas() . "<br>";
    echo "Tercera llamada: " . contarLlamadas();

    ?>

</body>
</html>