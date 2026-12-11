<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['paso2'])) {
        require('poc1.php');
        die;
    }
}

$datos = [];

if (isset($_POST['datos_json'])) {
    $datos = json_decode($_POST['datos_json'], true);
}

$datos['dato1'] = htmlspecialchars($_POST['dato1'] ?? $datos['dato1'] ?? '');
$datos['dato2'] = htmlspecialchars($_POST['dato2'] ?? $datos['dato2'] ?? '');
$datos['dato3'] = htmlspecialchars($_POST['dato3'] ?? $datos['dato3'] ?? '');

$json_datos = json_encode($datos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>POC2</title>
</head>
<body>
    <h1>Página 2</h1>

    <form method="POST">
        <label for="dato2">Dato2:</label>
        <input type="text" id="dato2" name="dato2" value="<?= $datos['dato2'] ?>">

        <input type="hidden" name="dato1" value="<?= $datos['dato1'] ?>">

        <input type="hidden" name="dato3" value="<?= $datos['dato3'] ?>">

        <input type="hidden" name="datos_json" value="<?= htmlspecialchars($json_datos) ?>">

        <button type="submit" name="paso2">Enviar</button>
    </form>
</body>
</html>
