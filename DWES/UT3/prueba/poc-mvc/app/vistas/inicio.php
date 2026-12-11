<?php
declare(strict_types=1);
namespace App\Vistas;
/**
 * @file
 * Clase Vista de Inicio
 *
 * Presenta la vista inicial de la aplicación.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;
use App\Modelos\Productos;

/**
 * Clase Vista de Inicio
 *
 * Presenta la vista inicial de la aplicación.
 */
class Inicio{
	/**
	* Carga y envía el HTML de la página inicial.
	*/
	public function mostrar():void {
		$modelo = new Productos();
		$productos = $modelo->listar();
		require(Configurador::ver('path_vistas').'inicio.html');
	}
}
