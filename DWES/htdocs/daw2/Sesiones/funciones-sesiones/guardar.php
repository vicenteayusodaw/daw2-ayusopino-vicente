<?php
session_start();
$_SESSION['usuario'] = 'Luis';
$_SESSION['visitas'] = 1;
echo 'Datos guardados.';