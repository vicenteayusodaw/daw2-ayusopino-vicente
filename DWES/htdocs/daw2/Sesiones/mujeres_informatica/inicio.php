
<?php
// Iniciamos la sesion para saber quien esta utilizando la pagina.
session_start();

// Indicamos donde estan los archivos con los datos y las fotografias.
$archivo = "datos/mujeres.json";
$carpetaImagenes = "datos/imagenes/";

// Leemos las publicaciones guardadas en el archivo JSON.
$mujeres = json_decode(file_get_contents($archivo), true);
$busqueda = "";
$error = "";

// Comprobamos si hay un usuario registrado.
// El usuario invitado no puede publicar, modificar ni borrar.
$registrado = false;

if (isset($_SESSION["usuario"]) && $_SESSION["usuario"] != "invitado") {
    $registrado = true;
}

// ---------------------------------------------
// ACCIONES DEL FORMULARIO
// Publicar, modificar, borrar y comentar.
// ---------------------------------------------

if ($_SERVER["REQUEST_METHOD"] == "POST" && $registrado) {

    $accion = $_POST["accion"];

    // -----------------------------------------
    // PUBLICAR O MODIFICAR UNA PUBLICACION.
    // -----------------------------------------

    if ($accion == "publicar" || $accion == "modificar") {

        // Recogemos los datos escritos en el formulario.
        $nombre = trim($_POST["nombre"]);
        $aportacion = trim($_POST["aportacion"]);
        $id = "";

        // Si estamos modificando, recogemos el ID.
        if (isset($_POST["id"])) {
            $id = $_POST["id"];
        }

        // Comprobamos que los campos tengan contenido.
        if ($nombre == "" || $aportacion == "") {

            $error = "Debes rellenar todos los campos.";

        } else {

            $nombreImagen = "";

            // Comprobamos si se ha seleccionado una fotografia.
            if (isset($_FILES["imagen"]) && $_FILES["imagen"]["name"] != "") {

                // Comprobamos si se ha subido correctamente.
                if ($_FILES["imagen"]["error"] != 0) {

                    $error = "Ha ocurrido un error al subir la fotografia.";

                } else {

                    // Comprobamos que la fotografia no supere los 2 MB.
                    if ($_FILES["imagen"]["size"] > 2 * 1024 * 1024) {

                        $error = "La fotografia no puede superar los 2 MB.";

                    } else {

                        // Obtenemos la informacion de la imagen.
                        // Tambien comprobamos que sea una imagen real.
                        $datosImagen = getimagesize($_FILES["imagen"]["tmp_name"]);

                        if ($datosImagen == false) {

                            $error = "El archivo seleccionado no es una imagen.";

                        } else {

                            // Comprobamos que el formato sea JPG, PNG o WebP.
                            if (
                                $datosImagen["mime"] != "image/jpeg" &&
                                $datosImagen["mime"] != "image/png" &&
                                $datosImagen["mime"] != "image/webp"
                            ) {

                                $error = "Solo se permiten imagenes JPG, PNG o WebP.";

                            // Comprobamos que no supere los 2000 pixeles de ancho o alto.
                            } elseif ($datosImagen[0] > 2000 || $datosImagen[1] > 2000) {

                                $error = "La imagen no puede superar los 2000 x 2000 pixeles.";

                            } else {

                                // Creamos un nombre para evitar que se repitan las fotografias.
                                $nombreImagen = time() . "_" . basename($_FILES["imagen"]["name"]);

                                // Guardamos la fotografia en la carpeta imagenes.
                                if (!move_uploaded_file($_FILES["imagen"]["tmp_name"], $carpetaImagenes . $nombreImagen)) {

                                    $error = "No se ha podido guardar la fotografia.";
                                }
                            }
                        }
                    }
                }
            }

            // Para crear una publicacion es obligatorio seleccionar una fotografia.
            if ($accion == "publicar" && $nombreImagen == "" && $error == "") {

                $error = "Selecciona una fotografia.";
            }

            // -----------------------------------------
            // GUARDAR UNA NUEVA PUBLICACION.
            // -----------------------------------------

            if ($error == "" && $accion == "publicar") {

                // Creamos una nueva publicacion con los datos del formulario.
                $nuevaMujer = [
                    "id" => (string)(time() . count($mujeres)),
                    "nombre" => $nombre,
                    "aportacion" => $aportacion,
                    "imagen" => $nombreImagen,
                    "autor" => $_SESSION["usuario"],
                    "comentarios" => []
                ];

                // Añadimos la publicacion al final de la lista.
                $mujeres[] = $nuevaMujer;
            }

            // -----------------------------------------
            // MODIFICAR UNA PUBLICACION EXISTENTE.
            // -----------------------------------------

            if ($error == "" && $accion == "modificar") {

                foreach ($mujeres as $i => $mujer) {

                    // Solo el autor puede modificar su propia publicacion.
                    if ($mujer["id"] == $id && $mujer["autor"] == $_SESSION["usuario"]) {

                        $mujeres[$i]["nombre"] = $nombre;
                        $mujeres[$i]["aportacion"] = $aportacion;

                        // Si se ha subido otra fotografia, cambiamos su nombre.
                        // Si no se ha seleccionado ninguna, conservamos la anterior.
                        if ($nombreImagen != "") {
                            $mujeres[$i]["imagen"] = $nombreImagen;
                        }
                    }
                }
            }

            // Si no hay errores, guardamos los cambios en el JSON.
            if ($error == "") {

                file_put_contents($archivo, json_encode($mujeres, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

                // Volvemos a la pagina principal.
                header("Location: inicio.php");
                exit;
            }
        }
    }

    // -----------------------------------------
    // BORRAR UNA PUBLICACION PROPIA.
    // -----------------------------------------

    if ($accion == "borrar") {

        $id = $_POST["id"];

        foreach ($mujeres as $i => $mujer) {

            // Comprobamos que la publicacion pertenece al usuario conectado.
            if ($mujer["id"] == $id && $mujer["autor"] == $_SESSION["usuario"]) {

                // Eliminamos la publicacion de la lista.
                unset($mujeres[$i]);
            }
        }

        // Reordenamos los indices despues de borrar.
        $mujeres = array_values($mujeres);

        // Guardamos los cambios en el JSON.
        file_put_contents($archivo, json_encode($mujeres, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        header("Location: inicio.php");
        exit;
    }

    // -----------------------------------------
    // AÑADIR UN COMENTARIO.
    // -----------------------------------------

    if ($accion == "comentar") {

        $id = $_POST["id"];
        $comentario = trim($_POST["comentario"]);

        // Comprobamos que el comentario no este vacio.
        if ($comentario != "") {

            foreach ($mujeres as $i => $mujer) {

                // Buscamos la publicacion donde queremos comentar.
                if ($mujer["id"] == $id) {

                    // Guardamos el usuario y el texto del comentario.
                    $nuevoComentario = [
                        "usuario" => $_SESSION["usuario"],
                        "texto" => $comentario
                    ];

                    // Añadimos el comentario a la publicacion.
                    $mujeres[$i]["comentarios"][] = $nuevoComentario;
                }
            }

            // Guardamos los comentarios en el JSON.
            file_put_contents($archivo, json_encode($mujeres, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        // Volvemos al detalle de la publicacion.
        header("Location: inicio.php?ver=" . urlencode($id));
        exit;
    }
}

// ---------------------------------------------
// CONSULTAR UNA PUBLICACION.
// ---------------------------------------------

$publicacion = null;

// Comprobamos si se ha seleccionado una publicacion.
if (isset($_GET["ver"])) {

    foreach ($mujeres as $mujer) {

        if ($mujer["id"] == $_GET["ver"]) {
            $publicacion = $mujer;
        }
    }
}

// ---------------------------------------------
// BUSCAR PUBLICACIONES.
// ---------------------------------------------

if (isset($_GET["buscar"])) {
    $busqueda = $_GET["buscar"];
}

$mujeresFiltradas = [];

foreach ($mujeres as $mujer) {

    // Juntamos el nombre y la aportacion para realizar la busqueda.
    $texto = strtolower($mujer["nombre"] . " " . $mujer["aportacion"]);

    // Buscamos sin distinguir entre mayusculas y minusculas.
    if ($busqueda == "" || strpos($texto, strtolower($busqueda)) !== false) {

        $mujeresFiltradas[] = $mujer;
    }
}

// ---------------------------------------------
// CARGAR UNA PUBLICACION PARA EDITAR.
// ---------------------------------------------

$editar = null;

// Comprobamos si se ha pulsado la opcion de editar.
if (isset($_GET["editar"]) && $registrado) {

    foreach ($mujeres as $mujer) {

        // Solo el autor puede modificar su propia publicacion.
        if ($mujer["id"] == $_GET["editar"] && $mujer["autor"] == $_SESSION["usuario"]) {

            $editar = $mujer;
        }
    }
}

// Mostramos la pagina con los datos que hemos preparado.
require "inicio.html";

?>
