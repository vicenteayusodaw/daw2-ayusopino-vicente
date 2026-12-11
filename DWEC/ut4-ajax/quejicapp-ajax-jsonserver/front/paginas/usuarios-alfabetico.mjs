//-------------------------------------------
// Importamos las funciones necesarias
//-------------------------------------------
import { listar } from '../js/servicios/usuarios.mjs';

//-------------------------------------------
// Inicializamos la pantalla y sus variables
//-------------------------------------------
export function iniciar() {
    // guardamos la sección actual para no mezclar los elementos de diferentes pantallas
    const vista = $('#workspace > section');
    let usuarios = [];
    let letra = '';

    //-------------------------------------------
    // Creamos un botón para cada letra del alfabeto
    //-------------------------------------------
    function crearBoton(valor, texto) {
        const boton = $('<button class="btn btn-sm btn-outline-primary">').text(texto);
        boton.on('click', function () {
            letra = valor;
            vista.find('#letras button').removeClass('active');
            $(this).addClass('active');
            mostrar();
        });
        vista.find('#letras').append(boton);
    }

    //-------------------------------------------
    // Generamos los botones del alfabeto
    //-------------------------------------------
    crearBoton('', 'Todas');
    for (const inicial of 'ABCDEFGHIJKLMNÑOPQRSTUVWXYZ') {
        crearBoton(inicial, inicial);
    }
    vista.find('#letras button').first().addClass('active');

    //-------------------------------------------
    // Filtramos los registros y rellenamos la tabla
    //-------------------------------------------
    function mostrar() {
        vista.find('#filas').empty();
        let total = 0;
        for (const usuario of usuarios) {
            // continue salta el registro que no comienza por la letra elegida
            if (letra !== '' && !usuario.nombre.toUpperCase().startsWith(letra)) continue;
            // creamos una fila del DOM; text() muestra los datos como texto y no como código HTML
            const fila = $('<tr>');
            fila.append($('<td>').text(usuario.id));
            fila.append($('<td>').text(usuario.nombre));
            fila.append($('<td>').text(usuario.email));
            fila.append($('<td>').text(usuario.telefono));
            fila.append($('<td>').text(usuario.edad));
            fila.append($('<td>').text(usuario.rol));
            vista.find('#filas').append(fila);
            total++;
        }
        if (total === 0) vista.find('#filas').append('<tr><td colspan="6">No hay resultados.</td></tr>');
        vista.find('#total').text('Resultados: ' + total);
    }

    //-------------------------------------------
    // Cargamos los datos desde el servidor y los ordenamos
    //-------------------------------------------
    return listar().then(function (datos) {
        usuarios = datos;
        // localeCompare compara los textos según el orden alfabético español
        usuarios.sort(function (a, b) { return a.nombre.localeCompare(b.nombre, 'es'); });
        mostrar();
    }).catch(function () {
        vista.find('#mensaje').addClass('alert alert-danger').text('No se ha podido conectar con JSON Server.');
    });
}
