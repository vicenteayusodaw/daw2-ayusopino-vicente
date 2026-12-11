<?php
$visitas = $_COOKIE['visitas'] ?? 0;
$caducidad = time() + (7 * 24 * 60 * 60); // 7 días

if($visitas === 0) {
        setcookie('visitas', 1, [
            'expires' => $caducidad,
            'path' => '/'
        ]);
    } else {
        $visitas++;
        setcookie('visitas', $visitas, [
            'expires' => $caducidad,
            'path' => '/'
        ]);
    }

if(isset($_POST['reiniciar'])) {
    setcookie('visitas', 0, [
            'expires' => time() - 3600,
            'path' => '/'
        ]);
        $visitas = 0;
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2.2 - Contador de visitas</title>
</head>
<body>
    <h1>Ejercicio 2.2 - Contador de visitas</h1>
    <?php if($visitas === 0): ?>
        <p>Esta es tu primera visita.</p>
    <?php else: ?>
        <p>Has visitado esta página <strong><?= $visitas ?></strong> veces.</p>
    <?php endif; ?>

    <form method="POST">
        <button type="submit" name="reiniciar">Reiniciar contador</button>
    </form>
</body>
</html>