<?php
	return [
		//método HTTP, path, clase Controlador, acción
		['GET', '/', 'App\Controladores\Login', 'ver'],
		['POST', '/login', 'App\Controladores\Login', 'autenticar'],
		['GET', '/inicio', 'App\Controladores\Inicio', 'ver'],
		['GET', '/producto', 'App\Controladores\Producto', 'ver'],
		['POST', '/producto', 'App\Controladores\Producto', 'insertar'],
	];
