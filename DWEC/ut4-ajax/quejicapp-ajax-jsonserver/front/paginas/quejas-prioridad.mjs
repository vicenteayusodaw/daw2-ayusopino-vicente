//-------------------------------------------
// Importamos las funciones necesarias
//-------------------------------------------
import { listar } from '../js/servicios/quejas.mjs';

//-------------------------------------------
// Inicializamos la pantalla y sus variables
//-------------------------------------------
export function iniciar() {
    // guardamos la sección actual para no mezclar los elementos de diferentes pantallas
    const vista = $('#workspace > section');
    let quejas = [];
    //-------------------------------------------
    // Actualizamos el listado al cambiar los filtros
    //-------------------------------------------
    vista.find('#filtro, #estado').on('change', mostrar);

    //-------------------------------------------
    // Filtramos los registros y rellenamos la tabla
    //-------------------------------------------
    function mostrar() {
        vista.find('#filas').empty();
        let total = 0;
        for (const queja of quejas) {
            // omitimos las quejas que no alcanzan la prioridad mínima
            if (queja.prioridad < Number(vista.find('#filtro').val())) continue;
            // solo aplicamos el filtro de estado si se ha seleccionado uno
            if (vista.find('#estado').val() !== '' && queja.estado !== vista.find('#estado').val()) continue;
            // creamos una fila del DOM; text() muestra los datos como texto y no como código HTML
            const fila = $('<tr>');
            fila.append($('<td>').text(queja.id));
            fila.append($('<td>').text(queja.titulo));
            fila.append($('<td>').text(queja.categoria));
            fila.append($('<td>').text(queja.prioridad));
            fila.append($('<td>').text(queja.estado));
            fila.append($('<td>').text(queja.fechaCreacion));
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
        quejas = datos;
        // si b tiene mayor prioridad aparece primero: orden descendente
        quejas.sort(function (a, b) { return b.prioridad - a.prioridad; });
        mostrar();
    }).catch(function () {
        vista.find('#mensaje').addClass('alert alert-danger').text('No se ha podido conectar con JSON Server.');
    });
}
