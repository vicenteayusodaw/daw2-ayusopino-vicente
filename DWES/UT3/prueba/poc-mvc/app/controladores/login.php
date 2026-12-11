<?php
declare(strict_types=1);
namespace App\Controladores;
/**
 * @file
 * Clase Controlador de Login
 *
 * Gestiona el Login de la aplicación.
 *
 * @author		 Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright	2026 Miguel Jaque Barbero
 * @license		GPL v3
 */

use App\Servicios\Configurador;
use App\Modelos\Usuarios;

/**
 * Clase Controlador de Login
 *
 * Gestiona el Login de la aplicación.
 */
class Login{
	private $vista;

	public function __construct(){
		$this->vista = new \App\Vistas\Login();
	}

	/**
	* Muestra el formulario de login.
	*/
	public function ver():void {
		$this->vista->mostrar();
	}

	/**
	* Comprueba que exista un usuario con la clave indicada.
	*/
	public function autenticar():void {
		//Procesamos los datos de la petición
		if ($_SERVER['REQUEST_METHOD'] !== 'POST')
			throw new Exception('Método inadecuado.');
		if (!isset($_POST['usuario']))
			throw new Exception('Falta parámetro \"usuario\".');
		if (!isset($_POST['clave']))
			throw new Exception('Falta parámetro \"clave\".');

		$usuario = trim($_POST['usuario']);
		$clave = $_POST['clave'];

		$usuarios = new Usuarios();
		$usuario_registrado = $usuarios->getUsuario($usuario);
		if (!$usuario_registrado){
			$this->vista->mostrar('Usuario inexistente');
			die();
		}
		if (!password_verify($clave, $usuario_registrado['hash'])){
			$this->vista->mostrar('Clave errónea.');
			die();
		}
		//El usuario se ha autenticado correctamente
		session_regenerate_id(true);	//Evita la fijación de sesión.
		$_SESSION['usuario'] = $usuario_registrado['usuario'];
		$_SESSION['usuario_id'] = $usuario_registrado['id'];
		$_SESSION['usuario_rol'] = $usuario_registrado['rol'];

		//Navegamos a la vista de inicio
		$ruta_base = Configurador::ver('ruta_base');
		header('Location: ' . $ruta_base . '/inicio', true, 303);
	}
}



