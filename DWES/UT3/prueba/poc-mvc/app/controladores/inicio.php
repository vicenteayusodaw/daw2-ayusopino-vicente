<?php
declare(strict_types=1);
namespace App\Controladores;
/**
 * @file
 * Clase Controlador de Inicio
 *
 * Gestiona la vista inicial de la aplicación.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

/**
 * Clase Controlador de Inicio
 *
 * Gestiona la vista inicial de la aplicación.
 */
class Inicio{
	private $vista;

	public function __construct(){
		$this->vista = new \App\Vistas\Inicio();
	}

	/**
	* Muestra la vista de inicio.
	*/
	public function ver():void {
		//Comprobar los permisos del usuario
		if (!isset($_SESSION['usuario_rol'])){
			header('HTTP/1.1 403 Forbidden');
			die();
		}
		$this->vista->mostrar();
	}

}



