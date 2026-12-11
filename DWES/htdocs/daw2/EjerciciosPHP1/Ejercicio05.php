<?php
    $precio = 100; // Cambiamos el nombre a $precio ya que su valor va a ir mutando
    $iva = 0.21;   // IVA del 21%
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 05</title>
</head>
<body>
    <h1>Ejercicio 05</h1>
    
    <!-- 1. Muestra el precio inicial (100) -->
    <p>Precio sin IVA: <?= $precio; ?> €</p>
    
    <!-- 2. Multiplica $precio por 0.21, guarda el resultado (21) en $iva y lo muestra -->
    <p>IVA (21%): <?= $iva *= $precio; ?> €</p>
    
    <!-- 3. Suma el nuevo valor de $iva (21) al $precio original (100) y muestra el total (121) -->
    <p>Precio con IVA: <?= $precio += $iva; ?> €</p>

</body>
</html>