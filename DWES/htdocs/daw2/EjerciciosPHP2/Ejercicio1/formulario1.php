<?php
    //var_dump($_GET);
    if($_SERVER['REQUEST_METHOD'] === 'GET'){
        if(isset($_GET['nombre'])){
            echo 'Hola '.htmlspecialchars($_GET['nombre']).'!';
            die;     
        }

    }

include('Ejercicio1.html');