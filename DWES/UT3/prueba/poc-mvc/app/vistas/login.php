<?php
declare(strict_types=1);
namespace App\Vistas;
/**
 * @file
 * Clase Vista de Login
 *
 * Presenta el formulario de login.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use \App\Servicios\Configurador;

/**
 * Clase Vista de Login
 *
 * Presenta el formulario de login.
 */
class Login{
	/**
	* Carga y envía el formulario de login.
	*/
	public function mostrar(): void{
		require(Configurador::ver('path_vistas').'login.html');
	} 
}
