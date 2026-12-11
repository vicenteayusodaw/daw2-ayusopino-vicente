<?php
// idioma por defecto
$idioma = $_COOKIE['idioma'] ?? 'espanol';
$caducidad = time() + (30 * 24 * 60 * 60); // 30 dias

// comprobar si se ha enviado el formulario
if (isset($_POST['idioma'])) {
    $idioma = $_POST['idioma'];

    // comprobar que el idioma sea valido
    if ($idioma == 'espanol' || $idioma == 'ingles' || $idioma == 'portugues') {
        // guardar la cookie durante 30 dias
        setcookie('idioma', $idioma, [
            'expires' => $caducidad,
            'path' => '/'
        ]);
    } else {
        $idioma = 'espanol';
    }
}

// comprobar que la cookie tenga un valor valido
if ($idioma != 'espanol' && $idioma != 'ingles' && $idioma != 'portugues') 
    $idioma = 'espanol';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 2.1 - Preferencia de idioma</title>
</head>
<body>

    <h1>Ejercicio 2.1 - Preferencia de idioma</h1>

    <form method="POST">
        <label for="idioma">Selecciona tu idioma:</label>

        <select name="idioma" id="idioma">
            <option value="espanol" <?= $idioma == 'espanol' ? 'selected' : '' ?>>Español</option>
            <option value="ingles" <?= $idioma == 'ingles' ? 'selected' : '' ?>>Inglés</option>
            <option value="portugues" <?= $idioma == 'portugues' ? 'selected' : '' ?>>Portugués</option>
        </select>

        <button type="submit">Guardar idioma</button>
    </form>

    <p>Idioma seleccionado: <?= htmlspecialchars($idioma) ?></p>

</body>
</html>