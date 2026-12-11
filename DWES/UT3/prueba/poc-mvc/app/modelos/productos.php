<?php
declare(strict_types=1);
namespace App\Modelos;
/**
 * @file
 * Clase Modelo de Productos
 *
 * Gestiona los datos del catálogo de productos.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;

/**
 * Clase Modelo de Productos
 *
 * Gestiona los datos del catálogo de productos.
 */
 class Productos{
 
 	/**
	*	@var Array estático con los productos disponibles
	**/
	private static $productos;

	/**
	*	Constructor de la clase.
	*	
	*	Carga los productos desde el json de datos.
	**/
	public function __construct(){
		self::$productos = json_decode(file_get_contents(Configurador::ver('path_productos')))->productos;
	}

	/**
	* Devuelve un array con todos los productos.
	*/
	public function listar(){
		return self::$productos;
	}

	/**
	* Añade un producto al array y actualiza el fichero.
	*
	* @param string nombre Nombre del producto.
	* @param float precio Precio del producto.
	*/
	public function insertar(string $nombre, float $precio): void{
		$producto = new \stdClass();
		$producto->id = 100;
		$producto->nombre = $nombre;
		$producto->precio = $precio;
		$producto->descripcion = '';
		$producto->categoria = '';
		$producto->stock = 0;
		$producto->material = '';
		$producto->nivel_magia = '';
		
		array_push(self::$productos, $producto);
		
		$this->guardar_fichero();
	}

	/**
	* Guarda los productos en el fichero de datos.
	*/
	private function guardar_fichero(): void{
		$objeto = new \stdClass();
		$objeto->productos = self::$productos;
		file_put_contents(Configurador::ver('path_productos'), json_encode($objeto, JSON_PRETTY_PRINT));
	}
	//Otros métodos: buscar(string), consultar(id), insertar...

 }
