<?php
session_start();
$usuario = $_SESSION['usuario'] ?? 'Invitado';
$visitas = $_SESSION['contador'] = ($_SESSION['contador'] ?? 0) + 1;

echo 'Hola, ' . htmlspecialchars($usuario, ENT_QUOTES, 'UTF-8');
echo '<p>Visitas: ' . $visitas . '</p>';

