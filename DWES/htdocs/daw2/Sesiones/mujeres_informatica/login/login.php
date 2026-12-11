<?php
// Iniciamos la sesion para guardar el usuario que entra.
session_start();

$error = "";
$usernameRecordado = "";

// Comprobamos si se ha enviado el formulario.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // El invitado puede entrar sin escribir usuario ni contrasena.
    if (isset($_POST["invitado"])) {
        $_SESSION["usuario"] = "invitado";
        header("Location: ../inicio.php");
        exit;
    }

    // Recogemos los datos escritos en el formulario.
    $usernameRecordado = trim($_POST["usuario"]);
    $contrasena = $_POST["contrasena"];

    if ($usernameRecordado == "" || $contrasena == "") {
        $error = "Introduce el usuario y la contrasena.";
    } else {
        // Leemos el archivo JSON que contiene los usuarios registrados.
        $rutaUsuarios = "../datos/datos_user.json";
        $datos = json_decode(file_get_contents($rutaUsuarios), true);
        $loginCorrecto = false;

        // Recorremos los usuarios hasta encontrar el nombre y la contrasena correctos.
        foreach ($datos["usuarios"] as $usuario) {
            if ($usuario["usuario"] == $usernameRecordado && password_verify($contrasena, $usuario["contraseña"])) {
                $loginCorrecto = true;
            }
        }

        // Si los datos son correctos, guardamos el nombre en la sesion.
        if ($loginCorrecto) {
            $_SESSION["usuario"] = $usernameRecordado;
            header("Location: ../inicio.php");
            exit;
        } else {
            $error = "Usuario o contrasena incorrectos.";
        }
    }
}

// Mostramos el formulario de inicio de sesion.
require "login.html";
?>
