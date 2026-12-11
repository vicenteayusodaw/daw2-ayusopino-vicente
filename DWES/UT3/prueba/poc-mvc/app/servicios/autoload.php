<?php

declare(strict_types=1);
/**
 * @file
 * Autoloader simple basado en espacios de nombres (namespaces).
 *
 * Registra una función de autoload que, cuando PHP necesita una clase
 * que no ha sido declarada, recorre los directorios indicados buscando
 * un fichero con el mismo nombre que la clase (o su ruta de namespace).
 *
 * @author     Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright  2026 Miguel Jaque Barbero
 * @license    GPL v3
 */


/**
 * Autoloader basado en un array de directorios.
 *
 * Dado el nombre completo de una clase convierte el nombre a minúsculas
 * y la busca en los directorios del array utilizando el separador de directorios.
 *
 * @param string $clase Nombre de la clase.
 *
 * @return void
 */
function autoload(string $clase): void{
	//echo "Clase: $clase<br/>";
	$fichero = ".." . DIRECTORY_SEPARATOR . str_replace("\\", DIRECTORY_SEPARATOR, strtolower($clase)).'.php';
	if (is_file($fichero))
		require_once $fichero;
}

//Registramos el autoload
spl_autoload_register('autoload');
