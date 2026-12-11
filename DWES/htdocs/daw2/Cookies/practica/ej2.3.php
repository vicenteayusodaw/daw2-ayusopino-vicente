<?php
// valores por defecto
$tema = 'claro';
$tamano = 'normal';
$elementos = '10';

// leer las cookies y comprobar sus valores
if (isset($_COOKIE['tema'])) {
    if ($_COOKIE['tema'] == 'claro' || $_COOKIE['tema'] == 'oscuro') {
        $tema = $_COOKIE['tema'];
    }
}

if (isset($_COOKIE['tamano'])) {
    if ($_COOKIE['tamano'] == 'pequeno' || $_COOKIE['tamano'] == 'normal' || $_COOKIE['tamano'] == 'grande') {
        $tamano = $_COOKIE['tamano'];
    }
}

if (isset($_COOKIE['elementos'])) {
    if ($_COOKIE['elementos'] == '10' || $_COOKIE['elementos'] == '20' || $_COOKIE['elementos'] == '50') {
        $elementos = $_COOKIE['elementos'];
    }
}

// comprobar si se ha enviado el formulario
if (isset($_POST['guardar'])) {
    $tema = $_POST['tema'];
    $tamano = $_POST['tamano'];
    $elementos = $_POST['elementos'];

    // comprobar que los valores sean correctos
    if ($tema != 'claro' && $tema != 'oscuro') {
        $tema = 'claro';
    }

    if ($tamano != 'pequeno' && $tamano != 'normal' && $tamano != 'grande') {
        $tamano = 'normal';
    }

    if ($elementos != '10' && $elementos != '20' && $elementos != '50') {
        $elementos = '10';
    }

    // guardar las preferencias durante 60 dias
    // path / permite utilizar las cookies en todo el sitio
    // secure false permite trabajar en localhost sin https
    // httponly true impide que javascript lea las cookies
    // samesite lax limita el envio en algunas peticiones desde otros sitios
    setcookie('tema', $tema, [
        'expires' => time() + 60 * 60 * 24 * 60,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    setcookie('tamano', $tamano, [
        'expires' => time() + 60 * 60 * 24 * 60,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    setcookie('elementos', $elementos, [
        'expires' => time() + 60 * 60 * 24 * 60,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// comprobar si se quieren restablecer las preferencias
if (isset($_POST['restablecer'])) {
    // borrar las cookies poniendo una fecha pasada
    setcookie('tema', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    setcookie('tamano', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    setcookie('elementos', '', [
        'expires' => time() - 3600,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // volver a los valores por defecto
    $tema = 'claro';
    $tamano = 'normal';
    $elementos = '10';
}

// aplicar el tema y el tamaño de texto
if ($tema == 'oscuro') {
    $fondo = '#222222';
    $texto = '#ffffff';
} else {
    $fondo = '#ffffff';
    $texto = '#222222';
}

if ($tamano == 'pequeno') {
    $fuente = '12px';
} elseif ($tamano == 'grande') {
    $fuente = '24px';
} else {
    $fuente = '16px';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Preferencias</title>

    <style>
        body {
            background-color: <?= htmlspecialchars($fondo) ?>;
            color: <?= htmlspecialchars($texto) ?>;
            font-size: <?= htmlspecialchars($fuente) ?>;
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        select, button {
            padding: 8px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    <h1>Preferencias de la aplicación</h1>

    <form method="POST">
        <label for="tema">Tema:</label>
        <select name="tema" id="tema">
            <option value="claro" <?= $tema == 'claro' ? 'selected' : '' ?>>Claro</option>
            <option value="oscuro" <?= $tema == 'oscuro' ? 'selected' : '' ?>>Oscuro</option>
        </select>

        <label for="tamano">Tamaño del texto:</label>
        <select name="tamano" id="tamano">
            <option value="pequeno" <?= $tamano == 'pequeno' ? 'selected' : '' ?>>Pequeño</option>
            <option value="normal" <?= $tamano == 'normal' ? 'selected' : '' ?>>Normal</option>
            <option value="grande" <?= $tamano == 'grande' ? 'selected' : '' ?>>Grande</option>
        </select>

        <label for="elementos">Elementos por página:</label>
        <select name="elementos" id="elementos">
            <option value="10" <?= $elementos == '10' ? 'selected' : '' ?>>10</option>
            <option value="20" <?= $elementos == '20' ? 'selected' : '' ?>>20</option>
            <option value="50" <?= $elementos == '50' ? 'selected' : '' ?>>50</option>
        </select>

        <br><br>

        <button type="submit" name="guardar">Guardar preferencias</button>
        <button type="submit" name="restablecer">Restablecer preferencias</button>
    </form>

    <h2>Configuración actual</h2>

    <p>Tema: <?= htmlspecialchars($tema) ?></p>
    <p>Tamaño del texto: <?= htmlspecialchars($tamano) ?></p>
    <p>Elementos por página: <?= htmlspecialchars($elementos) ?></p>

</body>
</html>