<?php
declare(strict_types=1);
namespace App\Vistas;
/**
 * @file
 * Clase Vista de Alta de Producto
 *
 * Presenta la vista con el formulario para dar de alta un producto.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;

/**
 * Clase Vista de Alta de Producto.
 *
 * Presenta la vista con el formulario para dar de alta un producto.
 */
class ProductoAlta{
	/**
	* Carga y envía el HTML.
	*/
	public function mostrar():void {
		$token = $_SESSION['csrf_token'];
		require(Configurador::ver('path_vistas').'producto_alta.html');
	}
}
