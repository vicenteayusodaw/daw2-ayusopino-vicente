<?php
    //var_dump($_POST);
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(isset($_POST['num1']) && isset($_POST['num2'])){
            echo $_POST['num1'].' + '.$_POST['num2'].' = '.($_POST['num1'] + $_POST['num2']);
            die;
        }
    }
include('Ejercicio3.html');