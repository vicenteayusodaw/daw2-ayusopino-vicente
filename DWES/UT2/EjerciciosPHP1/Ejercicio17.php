<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 17</title>
</head>
<body>
    <h1>Ejercicio 17</h1>

    <?php

    function saludar($nombre = "Usuario") {
        return "Hola, " . $nombre;
    }

    echo saludar("Vicente") . "<br>";
    echo saludar("Juan") . "<br>";
    echo saludar("Ana") . "<br>";
    echo saludar();

    ?>

</body>
</html>