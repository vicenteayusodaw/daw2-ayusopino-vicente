<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 16</title>
</head>
<body>
    <h1>Ejercicio 16</h1>
    <?php

    $alumnos = [
        [
            "nombre" => "Vicente",
            "edad" => 18,
            "nota" => 7.5
        ],
        [
            "nombre" => "Juan",
            "edad" => 19,
            "nota" => 8
        ],
        [
            "nombre" => "Ana",
            "edad" => 21,
            "nota" => 9
        ]
    ];

    echo "<table border='1'>";

    echo "<tr>";
    echo "<th>Nombre</th>";
    echo "<th>Edad</th>";
    echo "<th>Nota</th>";
    echo "</tr>";

    foreach ($alumnos as $alumno) {
        echo "<tr>";

        foreach ($alumno as $dato) {
            echo "<td>$dato</td>";
        }

        echo "</tr>";
    }

    echo "</table>";

    ?>

</body>
</html>