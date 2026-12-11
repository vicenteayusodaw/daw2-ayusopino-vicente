<?php
declare(strict_types=1);
namespace App\Servicios;
/**
 * @file
 * Clase Enrutador
 *
 * Carga las rutas y al enrutar crea el controlador y llama a su método.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;

/**
 * Clase Enrutador
 *
 * Carga las rutas y al enrutar crea el controlador y llama a su método.
 */
class Enrutador{

	/**
	 * Rutas de acceso a la aplicación.
	 *
	 * @var array<int, string $metodo_http, string $path, string $controlador, string $accion_controlador>
	 */
	private static array $rutas;

	/**
	* Carga las rutas desde el fichero de configuración.
	*/
	private static function cargar(): void{
		self::$rutas = require(Configurador::ver('path_rutas'));
	}

	/*
	* Analiza la petición HTTP para identificar y llamar al controlador adecuado.
	*
	* Recorre el array de rutas para encontrar coincidencias. Luego instancia y llama al controlador.
	*/
	public static function enrutar(): void{
		//Carga las rutas
		self::cargar();

		//Analiza la petición
		$peticion = [];
		$peticion['metodo'] = strtoupper($_SERVER['REQUEST_METHOD']) ?? 'GET';
		$ruta_base = Configurador::ver('ruta_base');
		$peticion['path'] = str_replace($ruta_base, '',  parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

		foreach(self::$rutas as [$ruta_metodo, $ruta_path, $controlador, $accion]){
			//echo $peticion['path'] .' - '. $ruta_path. '<br/>';
			if ($peticion['metodo'] !== $ruta_metodo)
				continue;
			if ($peticion['path'] === $ruta_path){
				$controlador = new $controlador();
				$controlador->$accion();
				die();
	 		}
	 	}
		header('HTTP/1.1 404 Not Found');
		die();
	}
}
