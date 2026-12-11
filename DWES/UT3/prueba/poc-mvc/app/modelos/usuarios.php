<?php
declare(strict_types=1);
namespace App\Modelos;
/**
 * @file
 * Clase Modelo de Usuarios.
 *
 * Gestiona los datos de los usuarios.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;

/**
 * Clase Modelo de Usuarios.
 *
 * Gestiona los datos de los usuarios.
 */
class Usuarios {
	private static $usuarios;

	/**
	* Carga el fichero de usuario en la variable de clase.
	*/
	public function __construct(){
		self::$usuarios = require_once(Configurador::ver('path_usuarios'));
	}

	/**
	* Devuelve los datos de un usuario.
	* @param string $usuario Nombre del usuario.
	*
	* @return array[mixed] Array con los datos del usuario. Devuelve null si no existe coincidencia.
	*/
	public function getUsuario(string $usuario): array|null {
		foreach(self::$usuarios as $usuario_registrado){
			if ($usuario_registrado['usuario'] === $usuario){
				return $usuario_registrado;
			}
		}
		return null;
	}

}
