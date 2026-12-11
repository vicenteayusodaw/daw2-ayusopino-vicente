<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 14</title>
</head>
<body>
    
    <h1>Ejercicio 14</h1>

    <?php

    $alumno = [
        "nombre" => "Vicente",
        "edad" => 18,
        "ciclo" => "DAW",
        "nota media" => 7.5
    ];

    echo "<table border='1'>";

    foreach ($alumno as $clave => $valor) {
        echo "<tr>";
        echo "<td>$clave</td>";
        echo "<td>$valor</td>";
        echo "</tr>";
    }

    echo "</table>";

    ?>

</body>
</html>
