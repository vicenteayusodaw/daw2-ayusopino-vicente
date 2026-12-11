<?php
	$conexion = new PDO('sqlite:./demo.sqlite');
	$sql = 'SELECT id, nombre, email FROM usuarios ORDER BY id';
	$consulta = $conexion->query($sql);
	$usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
	
	//var_dump($usuarios);
	//die();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo PHP y SQLite</title>
    <link rel="stylesheet" href="demo.css">
    <script src="demo.js" defer></script>
</head>
<body>
    <header>
        <img
            src="https://migueljaque.com/img/miguel_avatar.png"
            alt="Avatar de Miguel Jaque"
            class="avatar"
        >
        <div>
            <h1>Demo PHP + SQLite</h1>
            <p>Consulta de una base de datos y generación dinámica de una tabla HTML.</p>
        </div>
    </header>

    <main>
		<?php
			echo "¡Hola Mundo!";
		?>
        <section>
            <h2>Usuarios registrados</h2>

                            <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    <tbody>
                                                    <tr>
                                <td>1</td>
                                <?php echo '<td> - '.$usuarios[0]["nombre"].'</td>'; ?>
                                <td>ana@example.com</td>
                            </tr>
                                                    <tr>
                                <td>2</td>
                                <td>Luis Pérez</td>
                                <td>luis@example.com</td>
                            </tr>
                                                    <tr>
                                <td>3</td>
                                <td>Marta López</td>
                                <td>marta@example.com</td>
                            </tr>
                                            </tbody>
                </table>
                    </section>
    </main>

    <footer>
        <p>Ejemplo didáctico de programación web en entorno servidor.</p>
    </footer>
</body>
</html>
