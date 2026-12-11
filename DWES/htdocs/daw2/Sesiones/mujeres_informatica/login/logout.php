<?php
// Iniciamos la sesion para poder cerrarla.
session_start();

// Vaciamos los datos de la sesion y la cerramos.
$_SESSION = [];
session_destroy();

// Volvemos a la pagina principal.
header("Location: ../inicio.php");
exit;
?>
