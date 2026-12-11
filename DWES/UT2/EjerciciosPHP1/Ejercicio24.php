<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 24</title>
</head>
<body>
    <h1>Ejercicio 24</h1>

    <?php

    class ErrorDeValidacion extends Exception {
    }

    function validarAlumno($nombre, $edad, $nota) {

        if ($nombre == "") {
            throw new ErrorDeValidacion("El nombre no puede estar vacío.");
        }

        if ($edad < 0 || $edad > 120) {
            throw new ErrorDeValidacion("La edad debe estar entre 0 y 120.");
        }

        if ($nota < 0 || $nota > 10) {
            throw new ErrorDeValidacion("La nota debe estar entre 0 y 10.");
        }

        return "Los datos son correctos.";
    }

    try {
        echo validarAlumno("Vicente", 18, 7.5) . "<br>";
        echo validarAlumno("", 18, 7.5);
    } catch (ErrorDeValidacion $e) {
        echo "Error: " . $e->getMessage();
    }

    ?>

</body>
</html>