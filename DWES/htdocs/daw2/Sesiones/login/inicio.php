<?php
/*
 * inicio.php
 * ----------
 * Página privada: solo se puede ver si has iniciado sesión.
 */

// Recuperamos la sesión que se creó en login.php.
session_start();

// Si en la sesión NO existe 'usuario', significa que no has pasado por el
// login (o que la sesión ha caducado). Te devolvemos al login y paramos el
// script con die() para que no se muestre nada de la página privada.
if(!isset($_SESSION['usuario'])){
    header('Location: login.php');
    die();
}

// Si hemos llegado aquí, el usuario SÍ está logueado: mostramos la página.
// (Antes había aquí un require('login.php') que pintaba el formulario de login
// debajo de la página de inicio. Sobraba y se ha quitado.)
require('inicio.html');
