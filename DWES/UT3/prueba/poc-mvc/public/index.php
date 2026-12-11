<?php
declare(strict_types=1);
/**
 * @file
 * Punto de Entrada Único - Front Controller 
 *
 * Procesa todas las peticiones HTTP para:
 *  - Abrimos la sesión.
 * 	- Carga el autoload.
 * 	- Cargar la configuración.
 * 	- Procesar los Middlewares: autenticación, logging...
 * 	- Realizar el Routing: 
 * 		- Identificar el controlador y métodos solicitados.
 * 		- Instanciar el controlador y llamar al método.
 *
 * @author     Miguel Jaque Barbero <mjaqueb01@educarex.es>
 * @copyright  2026 Miguel Jaque Barbero
 * @license    GPL v3
 */
 try{
 	session_start();

 	require('../app/servicios/autoload.php');

	App\Servicios\Configurador::iniciar();

	//Middlewares

	App\Servicios\Enrutador::enrutar();
	die();
 }catch(Exception $e){
	header('HTTP/1.1 400 Bad Request');
	if (App\Servicios\Configurador::ver('debug')){
		echo ('<pre>' . $e->getMessage()).'<br/>';
		print_r($e->getTrace());
	}
 }catch(Throwable $e){
 	header('HTTP/1.1 500 Internal Server Error');
	if (App\Servicios\Configurador::ver('debug')){
		echo ('<pre>' . $e->getMessage()).'<br/>';
		print_r($e->getTrace());
	}
 }




