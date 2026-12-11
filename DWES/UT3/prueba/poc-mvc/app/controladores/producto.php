<?php
declare(strict_types=1);
namespace App\Controladores;
/**
 * @file
 * Clase Controlador de Producto
 *
 * Gestiona las vistas de Productos.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

/**
 * Clase Controlador de Producto
 *
 * Gestiona las vistas de Productos.
 */
use App\Modelos\Productos;
use App\Servicios\Configurador;

class Producto{
	private $vista_alta;

	public function __construct(){
		$this->vista_alta = new \App\Vistas\ProductoAlta();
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
		if ($_SESSION['usuario_rol'] !== 'admin'){
			header('HTTP/1.1 403 Forbidden');
			die();
		}
		//Creamos el token de CSRF
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
		$this->vista_alta->mostrar();
	}

	/**
	* Realiza el alta de un producto.
	* 
	* Recibe los parámetros por POST:
	* - nombre: nombre del producto.
	* - precio: precio del producto.
	* Lo da de alta en el modelo de productos.
	*/
	public function insertar(): void{
		//Procesamos los datos de la petición
		if ($_SERVER['REQUEST_METHOD'] !== 'POST')
			throw new \Exception('Método inadecuado.');
		if (!isset($_POST['nombre']))
			throw new \Exception('Falta parámetro \"nombre\".');
		if (!isset($_POST['precio']))
			throw new \Exception('Falta parámetro \"precio\".');

		//Comprobamos el token CSRF
		if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))
			throw new \Exception('Error de validación CSRF".');

		//Validamos los parámetros
		if (strlen($_POST['nombre']) < 3)
			throw new \Exception('El nombre debe tener un longitud mínima de 3 caracteres.');
		if (!is_numeric($_POST['precio']))
			throw new \Exception('El precio debe ser numérico.');
		if ($_POST['precio'] < 0)
			throw new \Exception('El precio debe ser positivo.');

		$nombre = trim($_POST['nombre']);
		$precio = floatval($_POST['precio']);

		$modelo_productos = new Productos();
		$modelo_productos->insertar($nombre, $precio);

		//Navegamos a la página de inicio
		header('Location: ' . Configurador::ver('ruta_base') . '/inicio', true, 303);
	}

}



