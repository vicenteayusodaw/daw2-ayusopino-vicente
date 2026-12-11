<?php
declare(strict_types=1);
namespace App\Servicios;
/**
 * @file
 * Clase Configurador para gestionar parámetros de configuración.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

/**
 * Gestor de parámetros de configuración de la aplicación.
 *
 * Mantiene un array estático de parámetros 
 * accesible mediante métodos estáticos y de instancia.
 */
class Configurador{
	/**
	 * Parámetros de configuración.
	 *
	 * @var array<string, mixed>
	 */
	private static array $parametros;

	/**
	 * Iniciar la configuración.
	 *
	 * Carga la configuración inicial de la aplicación en función del parámetro 'debug'.
	 *
	 */
	public static function iniciar(): void{
		self::$parametros = require('../config/config.php');
		// Establecer la zona horaria
		date_default_timezone_set('Europe/Madrid');
		
		if (self::$parametros['debug']) {
			// Mostrar todos los errores durante el desarrollo
			ini_set('display_errors', 'E_ALL');
			ini_set('error_reporting', 1);
		}else{
			ini_set('display_errors', '0');
			ini_set('error_reporting', 0);
		}
	}

	/**
	* Ver el valor de un parámetro de configuración.
	*
	* @param string $parametro Nombre del parámetro.
	*
	* @return mixed Valor del parámetro.
	*/
	public static function ver(string $parametro): mixed{
		return self::$parametros[$parametro] ?? null;
	}
}
