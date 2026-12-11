//-------------------------------------------
// Importamos las funciones necesarias
//-------------------------------------------
import * as servicio from '../js/servicios/quejas.mjs';
import * as usuarios from '../js/servicios/usuarios.mjs';
import { cargarModal, abrirModal, cerrarModal } from '../js/componentes/modal.mjs';
import { campoNumerico } from '../js/componentes/campo-numerico.mjs';

//-------------------------------------------
// Inicializamos la pantalla y sus variables
//-------------------------------------------
export function iniciar() {
    // guardamos la sección actual para no mezclar los elementos de diferentes pantallas
    const vista = $('#workspace > section');
    let pagina = 1;
    // un id nulo indica que estamos creando un objeto nuevo
    let idActual = null;
    const limite = TABLA_REGISTROS_POR_PAGINA;

    //-------------------------------------------
    // Consultamos las quejas de la página actual
    //-------------------------------------------
    function cargarQuejas() {
        // si la pantalla ya no está en el documento no actualizamos su tabla
        if (!vista[0].isConnected) return;
        vista.find('#anterior, #siguiente, #orden').prop('disabled', true);
        return servicio.listarPagina(pagina, vista.find('#orden').val()).then(function (response) {
            // la cabecera de JSON Server indica el número total de registros sin paginar
            const cantidad = Number(response.headers.get('X-Total-Count'));
            // si falta la cabecera no podemos calcular la paginación correctamente
            if (!response.headers.has('X-Total-Count')) throw new Error('Falta el total de registros');
            // redondeamos hacia arriba el número de páginas y mantenemos al menos una
            const total = Math.max(1, Math.ceil(cantidad / limite));
            // si se borra el último registro de una página, retrocedemos a la última disponible
            if (pagina > total) {
                pagina = total;
                return cargarQuejas();
            }
            // convertimos la respuesta JSON a un array antes de construir la tabla
            return response.json().then(function (resultados) {
                vista.find('#mensaje').text('').removeClass('alert alert-danger');
                mostrarQuejas(resultados, total, cantidad);
            });
        }).catch(mostrarError).finally(function () {
            vista.find('#orden').prop('disabled', false);
        });
    }

    //-------------------------------------------
    // Construimos las filas de la tabla de quejas
    //-------------------------------------------
    function mostrarQuejas(resultados, total, cantidad) {
        vista.find('#filas').empty();

        for (const queja of resultados) {
            // creamos una fila del DOM; text() muestra los datos como texto y no como código HTML
            const fila = $('<tr>');
            fila.append($('<td>').text(queja.id));
            fila.append($('<td>').text(queja.titulo));
            fila.append($('<td>').text(queja.categoria));
            fila.append($('<td>').text(queja.prioridad));
            fila.append($('<td>').text(queja.estado));
            fila.append($('<td>').text(queja.fechaCreacion));
            fila.append($('<td>').text(queja.usuarioId));
            const editar = $('<button class="btn btn-sm btn-outline-primary me-2">Editar</button>');
            editar.on('click', function () { editarQueja(queja); });
            const borrar = $('<button class="btn btn-sm btn-outline-danger">Borrar</button>');
            borrar.on('click', function () { borrarQueja(queja.id); });
            fila.append($('<td class="text-nowrap">').append(editar, borrar));
            vista.find('#filas').append(fila);
        }

        if (resultados.length === 0) vista.find('#filas').append('<tr><td colspan="8">No hay registros.</td></tr>');
        vista.find('#paginaInfo').text('Página ' + pagina + ' de ' + total + ' · ' + cantidad + ' registros');
        // desactivamos anterior en la primera página y siguiente en la última
        vista.find('#anterior').prop('disabled', pagina === 1);
        vista.find('#siguiente').prop('disabled', pagina === total);
    }

    //-------------------------------------------
    // Preparamos el formulario para crear una queja
    //-------------------------------------------
    function nuevaQueja() {
        // un id nulo indica que estamos creando un objeto nuevo
        idActual = null;
        // el índice 0 obtiene el formulario HTML original para poder usar reset()
        vista.find('#formModal')[0].reset();
        vista.find('#prioridad').val(1);
        vista.find('#usuarioId').val('');
        abrirModal(vista, 'Crear queja');
    }

    //-------------------------------------------
    // Rellenamos el formulario con la queja seleccionada
    //-------------------------------------------
    function editarQueja(queja) {
        idActual = queja.id;
        vista.find('#titulo').val(queja.titulo);
        vista.find('#descripcion').val(queja.descripcion);
        vista.find('#categoria').val(queja.categoria);
        vista.find('#prioridad').val(queja.prioridad);
        vista.find('#estado').val(queja.estado);
        vista.find('#fechaCreacion').val(queja.fechaCreacion);
        vista.find('#usuarioId').val(queja.usuarioId);
        abrirModal(vista, 'Modificar queja');
    }

    //-------------------------------------------
    // Validamos los datos antes de enviarlos al servidor
    //-------------------------------------------
    function validar(datos) {
        if (datos.titulo.length < 3) return 'El título debe tener al menos 3 caracteres.';
        if (datos.descripcion.length < 10) return 'La descripción debe tener al menos 10 caracteres.';
        // comprobamos que el valor numérico sea entero y esté dentro de los límites
        if (!Number.isInteger(datos.prioridad) || datos.prioridad < 1 || datos.prioridad > 5) return 'La prioridad debe estar entre 1 y 5.';
        if (!datos.fechaCreacion) return 'Introduce una fecha válida.';
        if (!datos.usuarioId) return 'Selecciona un usuario.';
        return '';
    }

    //-------------------------------------------
    // Guardamos el registro mediante POST o PUT
    //-------------------------------------------
    function guardar(evento) {
        // evitamos el comportamiento por defecto del formulario o del enlace
        evento.preventDefault();
        const datos = {
            titulo: vista.find('#titulo').val().trim(),
            descripcion: vista.find('#descripcion').val().trim(),
            categoria: vista.find('#categoria').val().trim(),
            prioridad: Number(vista.find('#prioridad').val()),
            estado: vista.find('#estado').val().trim(),
            fechaCreacion: vista.find('#fechaCreacion').val().trim(),
            usuarioId: Number(vista.find('#usuarioId').val())
        };
        const error = validar(datos);
        if (error !== '') {
            vista.find('#errorModal').text(error);
            return;
        }

        let peticion;
        // sin id hacemos un POST; con id hacemos un PUT sobre el registro existente
        if (idActual === null) {
            peticion = servicio.crear(datos);
        } else {
            peticion = servicio.modificar(idActual, datos);
        }
        // desactivamos guardar mientras se realiza la petición para evitar duplicados
        vista.find('#formModal button[type=submit]').prop('disabled', true);
        peticion.then(function () {
            if (vista[0].isConnected) cerrarModal(vista);
            cargarQuejas();
        }).catch(function () {
            vista.find('#errorModal').text('No se han podido guardar los datos.');
        }).finally(function () {
            vista.find('#formModal button[type=submit]').prop('disabled', false);
        });
    }

    //-------------------------------------------
    // Solicitamos confirmación y borramos la queja
    //-------------------------------------------
    function borrarQueja(id) {
        if (!confirm('¿Quieres borrar este registro?')) return;
        servicio.borrar(id).then(cargarQuejas).catch(mostrarError);
    }

    //-------------------------------------------
    // Mostramos un mensaje si falla una operación
    //-------------------------------------------
    function mostrarError() {
        vista.find('#mensaje').addClass('alert alert-danger').text('No se ha podido realizar la operación. Comprueba JSON Server.');
    }

    //-------------------------------------------
    // Eventos de ordenación y paginación
    //-------------------------------------------
    vista.find('#orden').on('change', function () {
        pagina = 1;
        cargarQuejas();
    });
    vista.find('#anterior').on('click', function () {
        pagina--;
        cargarQuejas();
    });
    vista.find('#siguiente').on('click', function () {
        pagina++;
        cargarQuejas();
    });

    //-------------------------------------------
    // Cargamos los componentes y asociamos los eventos del formulario
    //-------------------------------------------
    return cargarModal(vista).then(function () {
        return campoNumerico(vista.find('#campoPrioridad'), 'prioridad', 1, 5);
    }).then(function () {
        return usuarios.listar().then(function (datos) {
            vista.find('#usuarioId').append($('<option>').val('').text('Selecciona un usuario'));
            for (const usuario of datos) {
                vista.find('#usuarioId').append($('<option>').val(usuario.id).text(usuario.nombre));
            }
        });
    }).then(function () {
        vista.find('#nuevo').prop('disabled', false).on('click', nuevaQueja);
        vista.find('#formModal').on('submit', guardar);
        return cargarQuejas();
    }).catch(mostrarError);
}
