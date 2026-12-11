<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['paso1'])) {
        require('poc2.php');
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
    <title>POC1</title>
</head>
<body>
    <h1>Página 1</h1>

    <form method="POST">
        <label for="dato1">Dato1:</label>
        <input type="text" id="dato1" name="dato1" value="<?= $datos['dato1'] ?>">

        <input type="hidden" name="dato2" value="<?= $datos['dato2'] ?>">

        <input type="hidden" name="dato3" value="<?= $datos['dato3'] ?>">

        <button type="submit" name="paso1">Enviar</button>

        <br><br>

        <label for="dato3">Dato3:</label>
        <select name="dato3" id="dato3">
            <option value="opcion1" <?= $datos['dato3'] == 'opcion1' ? 'selected' : '' ?>>Opción 1</option>
            <option value="opcion2" <?= $datos['dato3'] == 'opcion2' ? 'selected' : '' ?>>Opción 2</option>
            <option value="opcion3" <?= $datos['dato3'] == 'opcion3' ? 'selected' : '' ?>>Opción 3</option>
        </select>

        <button type="submit" name="paso1">Enviar</button>

        <input type="hidden" name="datos_json" value="<?= htmlspecialchars($json_datos) ?>">
    </form>
</body>
</html>
