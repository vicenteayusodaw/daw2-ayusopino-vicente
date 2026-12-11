<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if(isset($_POST)){
        
    }
}
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mujeres en la informática</title>
</head>
<body>
    <form action=POST>
        <label>Foto: 
            <input type=file></input>
        </label>
        <br>
        <label>Nombre:
            <input type="text"></input>
        </label>
        <br>
        <label>Descripcion: 
            <input type="textarea"></input>
        </label>
        <br>

        <button type=submit>Publicar</button>
    </form>
</body>
</html>