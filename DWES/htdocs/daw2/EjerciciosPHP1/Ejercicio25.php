<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 25</title>
</head>
<body>
    <h1>Ejercicio 25</h1>

    <?php

    function leerArchivo($ruta) {

        $archivo = null;

        try {

            $archivo = fopen($ruta, "r");

            if ($archivo == false) {
                throw new Exception("El archivo no existe.");
            }

            while (($linea = fgets($archivo)) !== false) {
                echo $linea . "<br>";
            }

        } catch (Exception $e) {

            echo "Error: " . $e->getMessage();

        } finally {

            if ($archivo != null) {
                fclose($archivo);
                echo "<br>Archivo cerrado.";
            }
        }
    }

    leerArchivo("texto.txt");

    ?>

</body>
</html>