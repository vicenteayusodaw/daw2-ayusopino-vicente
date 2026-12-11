<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 20</title>
</head>
<body>
    <h1>Ejercicio 20</h1>

    <?php

    require "Ejercicio20_Datos.php";

    function productoMasCaro($productos) {
        $mayor = $productos[0];

        foreach ($productos as $producto) {
            if ($producto["precio"] > $mayor["precio"]) {
                $mayor = $producto;
            }
        }

        return $mayor;
    }

    function productoMasBarato($productos) {
        $menor = $productos[0];

        foreach ($productos as $producto) {
            if ($producto["precio"] < $menor["precio"]) {
                $menor = $producto;
            }
        }

        return $menor;
    }

    echo "<h2>Productos</h2>";

    echo "<table border='1'>";

    echo "<tr>";
    echo "<th>Nombre</th>";
    echo "<th>Precio</th>";
    echo "<th>Stock</th>";
    echo "<th>Categoría</th>";
    echo "</tr>";

    $total = 0;

    foreach ($productos as $producto) {
        echo "<tr>";
        echo "<td>" . $producto["nombre"] . "</td>";
        echo "<td>" . $producto["precio"] . " €</td>";
        echo "<td>" . $producto["stock"] . "</td>";
        echo "<td>" . $producto["categoria"] . "</td>";
        echo "</tr>";

        $total = $total + ($producto["precio"] * $producto["stock"]);
    }

    echo "</table>";

    echo "<h2>Productos agotados</h2>";

    foreach ($productos as $producto) {
        if ($producto["stock"] == 0) {
            echo $producto["nombre"] . "<br>";
        }
    }

    echo "<h2>Valor total del inventario</h2>";
    echo $total . " €";

    $caro = productoMasCaro($productos);
    $barato = productoMasBarato($productos);

    echo "<h2>Producto más caro</h2>";
    echo $caro["nombre"] . " - " . $caro["precio"] . " €";

    echo "<h2>Producto más barato</h2>";
    echo $barato["nombre"] . " - " . $barato["precio"] . " €";

    echo "<h2>Productos por categoría</h2>";

    $categorias = [];

    foreach ($productos as $producto) {
        $categoria = $producto["categoria"];

        if (!isset($categorias[$categoria])) {
            $categorias[$categoria] = [];
        }

        $categorias[$categoria][] = $producto["nombre"];
    }

    foreach ($categorias as $categoria => $productosCategoria) {
        echo "<h3>" . $categoria . "</h3>";

        foreach ($productosCategoria as $nombre) {
            echo $nombre . "<br>";
        }
    }

    ?>

</body>
</html>