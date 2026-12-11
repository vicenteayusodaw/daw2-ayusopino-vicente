<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 15</title>
</head>
<body>

    <h1>Ejercicio 15</h1>

    <?php
        $numeros = [10, 5, 8, 20, 15];

        $maximo = max($numeros);
        $minimo = min($numeros);
        $suma = array_sum($numeros);
        $media = $suma / count($numeros);

        echo "Máximo: " . $maximo . "<br>";
        echo "Mínimo: " . $minimo . "<br>";
        echo "Suma: " . $suma . "<br>";
        echo "Media: " . $media;
    ?>

</body>
</html>