<?php
    $numero = 10;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 12</title>
</head>
<body>

    <h1>Ejercicio 12</h1>

    <?php
        do {
            echo $numero . "<br>";
            $numero--;
        } while ($numero >= 1);

        echo "¡Despegue!";
    ?>

</body>
</html>