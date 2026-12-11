//-------------------------------------------
// Importamos los servicios para consultar los datos
//-------------------------------------------
import * as quejas from '../js/servicios/quejas.mjs';
import * as usuarios from '../js/servicios/usuarios.mjs';

//-------------------------------------------
// Cargamos los indicadores y la gráfica del panel
//-------------------------------------------
export function iniciar() {
    const vista = $('#workspace > section');
    return quejas.listar().then(function (datos) {
        vista.find('#totalQuejas').text(datos.length);
        let pendientes = 0;
        let revision = 0;
        let progreso = 0;
        let resueltas = 0;

        // contamos las quejas de cada estado en un único recorrido
        for (const queja of datos) {
            if (queja.estado === 'pendiente') pendientes++;
            if (queja.estado === 'revision') revision++;
            if (queja.estado === 'progreso') progreso++;
            if (queja.estado === 'resuelta') resueltas++;
        }
        vista.find('#totalResueltas').text(resueltas);
        mostrarBarra(vista, 'pendiente', pendientes, datos.length);
        mostrarBarra(vista, 'revision', revision, datos.length);
        mostrarBarra(vista, 'progreso', progreso, datos.length);
        mostrarBarra(vista, 'resuelta', resueltas, datos.length);
        // devolvemos la segunda petición para que el siguiente then espere su respuesta
        return usuarios.listar();
    }).then(function (datos) {
        vista.find('#totalUsuarios').text(datos.length);
    }).catch(function () {
        vista.find('#aviso').prop('hidden', false).text('No se puede conectar con JSON Server.');
    });
}

//-------------------------------------------
// Dibujamos una barra según su porcentaje del total
//-------------------------------------------
function mostrarBarra(vista, estado, cantidad, total) {
    let porcentaje = 0;
    if (total > 0) {
        porcentaje = Math.round(cantidad * 100 / total); // evitamos dividir entre cero y redondeamos
    }
    // concatenamos el estado para localizar la barra y su texto por id
    vista.find('#cantidad-' + estado).text(cantidad + ' (' + porcentaje + ' %)');
    vista.find('#barra-' + estado).css('width', porcentaje + '%'); // el ancho representa el porcentaje
}
