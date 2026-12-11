<?php
session_start();
$usuario = $_SESSION['usuario'] ?? 'Invitado';
$visitas = $_SESSION['contador'] = ($_SESSION['contador'] ?? 0) + 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Borrar la sesión
    session_unset();
    session_destroy();
    header('Location: borrar.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borrar Sesión</title>
</head>
<body>
    <h1>Borrar Sesión</h1>
    <p>Hola, <?php echo htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8'); ?></p>
    <p>Visitas: <?php echo $visitas; ?></p>

    <form method="post" action="borrar.php">
        <button type="submit">Borrar Sesión</button>
    </form>
</body>
</html>