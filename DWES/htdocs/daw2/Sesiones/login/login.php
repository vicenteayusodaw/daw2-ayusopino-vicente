<?php
/*
 * login.php
 * ---------
 * Este es el "cerebro" del login. Hace tres cosas:
 *   1. Si entras por primera vez (GET), prepara lo necesario y enseña el formulario.
 *   2. Si envías el formulario (POST), valida lo que has escrito.
 *   3. Si todo es correcto, comprueba usuario y contraseña contra datos/datos.json
 *      y, si coinciden, te manda a inicio.php.
 *
 * El HTML del formulario NO está aquí, está en login.html. Al final de este
 * archivo hacemos require('login.html') para pintarlo.
 */

// Arrancamos la sesión. Hay que hacerlo ANTES de escribir nada en pantalla.
// La sesión es lo que nos permite "acordarnos" del usuario entre una página y otra.
session_start();

// Variables que usa login.html. Las creamos vacías desde el principio para que
// SIEMPRE existan, aunque entremos por GET y todavía no haya pasado nada.
$error = '';              // Aquí iremos acumulando los mensajes de error
$usernameRecordado = "";  // Para rellenar el campo usuario en el formulario

/*
 * TOKEN CSRF
 * ----------
 * Es un código aleatorio que se guarda en la sesión y se manda escondido en el
 * formulario (input hidden). Cuando se envía el formulario comprobamos que el
 * código que vuelve es el mismo. Así nos aseguramos de que el formulario lo ha
 * enviado nuestra propia página y no una web externa haciendo trampas.
 *
 * Lo creamos aquí, fuera del if del POST, para que SIEMPRE exista antes de
 * pintar el formulario. Solo se genera si todavía no existe en la sesión.
 */
if(!isset($_SESSION['csrf'])){
    $_SESSION['csrf'] = bin2hex(random_bytes(32)); // 32 bytes aleatorios pasados a texto
}

// Solo hacemos la validación cuando han pulsado "Entrar" (método POST).
// Si simplemente han abierto la página (GET), nos saltamos todo esto.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = '';

    /* ---------- 1. VALIDAR EL USUARIO ---------- */

    // isset comprueba que el campo "usuario" ha llegado en el formulario.
    if(!isset($_POST['usuario'])){
        $error .= ' Debe introducir un nombre de usuario';
    } else{
        // trim quita los espacios del principio y del final.
        // htmlspecialchars convierte símbolos peligrosos (< > " &) en texto
        // inofensivo, así nadie puede colarnos código HTML por el campo.
        $usuario = htmlspecialchars(trim($_POST['usuario']) ?? '');

        if ($usuario !== '') {
            // strlen cuenta los caracteres. Pedimos mínimo 3.
            if(strlen($usuario) < 3){
                $error .= ' Muy corto, al menos 3 caracteres';
            }
        } else{
            $error .= ' El nombre de usuario es obligatorio';
        }
    }

    /* ---------- 2. VALIDAR LA CONTRASEÑA ---------- */

    // OJO: el nombre tiene que ser EXACTAMENTE el "name" del input en login.html
    // (contrasena, sin ñ y sin nada más).
    if(!isset($_POST['contrasena'])){
        $error .= ' Debe introducir una contraseña';
    } else{
        // A la contraseña NO le hacemos htmlspecialchars: si lo hiciéramos,
        // una contraseña con & o < se transformaría y ya no coincidiría con
        // la que se usó para crear el hash. Solo le quitamos espacios con trim.
        $contrasena = trim($_POST['contrasena']);

        if ($contrasena !== '') {
            if(strlen($contrasena) < 6){
                $error .= ' Muy corta, al menos 6 caracteres';
            }
        } else{
            $error .= ' La contraseña es obligatoria';
        }
    }

    /* ---------- 3. COMPROBAR CON LOS USUARIOS REGISTRADOS ---------- */

    // Solo llegamos aquí si no ha habido ningún error de validación arriba.
    if($error === ''){

        // Comprobamos el token CSRF. Si falta o no coincide con el de la sesión,
        // recargamos el login y paramos (die) para que no se ejecute nada más.
        // El "?? ''" evita un aviso si el campo csrf ni siquiera llegó.
        if(($_POST['csrf'] ?? '') !== $_SESSION['csrf']){
            header('Location: login.php');
            die();
        }

        // Leemos el archivo JSON (en texto) y lo convertimos a array de PHP.
        // El "true" hace que lo devuelva como array y no como objeto.
        // La ruta es relativa a ESTE archivo: login/datos/datos.json
        $usuarios_registrados = json_decode(file_get_contents('datos/datos.json'), true);

        // Recorremos la lista de usuarios uno a uno.
        // (Ojo: la variable del bucle NO puede llamarse $usernameRecordado,
        // porque la pisaríamos y login.html fallaría al pintarla.)
        foreach($usuarios_registrados['usuarios'] as $usuarioRegistrado){

            // ¿Es este el usuario que ha escrito la persona?
            // Se compara respetando mayúsculas: "Ana" no es lo mismo que "ana".
            if($usuarioRegistrado['usuario'] === $usuario){

                // password_verify es la función que sirve para comprobar
                // contraseñas guardadas con password_hash. Recibe:
                //   1º la contraseña tal cual la escribió el usuario
                //   2º el hash guardado en el JSON
                // Devuelve true si coinciden. NO se puede comparar con ===
                // porque password_hash da un resultado distinto cada vez.
                // La clave del JSON lleva ñ: 'contraseña'.
                if(password_verify($contrasena, $usuarioRegistrado['contraseña'])){

                    // Login correcto: guardamos el usuario en la sesión.
                    // inicio.php mirará esto para saber que has iniciado sesión.
                    $_SESSION['usuario'] = $usuarioRegistrado['usuario'];

                    // Redirigimos a la página de inicio y paramos el script.
                    header('Location: inicio.php');
                    die();
                }

                // Encontramos el usuario pero la contraseña no coincide:
                // no hace falta seguir mirando al resto, salimos del bucle.
                break;
            }
        }

        // Si hemos llegado hasta aquí es que no hubo redirección: o el usuario
        // no existe o la contraseña es incorrecta. Damos un mensaje genérico
        // (sin decir cuál de las dos falló) para no dar pistas.
        $error .= ' Login incorrecto. Usuario o contraseña inválidos.';
    }
}

// Pintamos el formulario. Como es un require, login.html puede usar todas las
// variables de arriba ($error, $usernameRecordado y $_SESSION['csrf']).
require('login.html');
