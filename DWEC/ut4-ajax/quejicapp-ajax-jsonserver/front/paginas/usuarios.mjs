//-------------------------------------------
// Importamos las funciones necesarias
//-------------------------------------------
import * as servicio from '../js/servicios/usuarios.mjs';
import * as quejas from '../js/servicios/quejas.mjs';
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
    // Consultamos los usuarios de la página actual
    //-------------------------------------------
    function cargarUsuarios() {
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
                return cargarUsuarios();
            }
            // convertimos la respuesta JSON a un array antes de construir la tabla
            return response.json().then(function (resultados) {
                vista.find('#mensaje').text('').removeClass('alert alert-danger');
                mostrarUsuarios(resultados, total, cantidad);
            });
        }).catch(mostrarError).finally(function () {
            vista.find('#orden').prop('disabled', false);
        });
    }

    //-------------------------------------------
    // Construimos las filas de la tabla de usuarios
    //-------------------------------------------
    function mostrarUsuarios(resultados, total, cantidad) {
        vista.find('#filas').empty();

        for (const usuario of resultados) {
            // creamos una fila del DOM; text() muestra los datos como texto y no como código HTML
            const fila = $('<tr>');
            fila.append($('<td>').text(usuario.id));
            fila.append($('<td>').text(usuario.nombre));
            fila.append($('<td>').text(usuario.email));
            fila.append($('<td>').text(usuario.telefono));
            fila.append($('<td>').text(usuario.edad));
            fila.append($('<td>').text(usuario.rol));
            const editar = $('<button class="btn btn-sm btn-outline-primary me-2">Editar</button>');
            editar.on('click', function () { editarUsuario(usuario); });
            const borrar = $('<button class="btn btn-sm btn-outline-danger">Borrar</button>');
            borrar.on('click', function () { borrarUsuario(usuario.id); });
            fila.append($('<td class="text-nowrap">').append(editar, borrar));
            vista.find('#filas').append(fila);
        }

        if (resultados.length === 0) vista.find('#filas').append('<tr><td colspan="7">No hay registros.</td></tr>');
        vista.find('#paginaInfo').text('Página ' + pagina + ' de ' + total + ' · ' + cantidad + ' registros');
        // desactivamos anterior en la primera página y siguiente en la última
        vista.find('#anterior').prop('disabled', pagina === 1);
        vista.find('#siguiente').prop('disabled', pagina === total);
    }

    //-------------------------------------------
    // Preparamos el formulario para crear un usuario
    //-------------------------------------------
    function nuevaUsuario() {
        // un id nulo indica que estamos creando un objeto nuevo
        idActual = null;
        // el índice 0 obtiene el formulario HTML original para poder usar reset()
        vista.find('#formModal')[0].reset();
        vista.find('#edad').val(18);
        abrirModal(vista, 'Crear usuario');
    }

    //-------------------------------------------
    // Rellenamos el formulario con el usuario seleccionado
    //-------------------------------------------
    function editarUsuario(usuario) {
        idActual = usuario.id;
        vista.find('#nombre').val(usuario.nombre);
        vista.find('#email').val(usuario.email);
        vista.find('#telefono').val(usuario.telefono);
        vista.find('#edad').val(usuario.edad);
        vista.find('#rol').val(usuario.rol);
        abrirModal(vista, 'Modificar usuario');
    }

    //-------------------------------------------
    // Validamos los datos antes de enviarlos al servidor
    //-------------------------------------------
    function validar(datos) {
        if (datos.nombre.length < 3) return 'El nombre debe tener al menos 3 caracteres.';
        // usamos la validación del input de tipo email definido en el HTML
        if (!vista.find('#email')[0].checkValidity()) return 'Introduce un correo válido.';
        // la expresión regular exige exactamente nueve dígitos, desde el principio hasta el final
        if (!/^[0-9]{9}$/.test(datos.telefono)) return 'El teléfono debe tener 9 cifras.';
        // comprobamos que el valor numérico sea entero y esté dentro de los límites
        if (!Number.isInteger(datos.edad) || datos.edad < 18 || datos.edad > 100) return 'La edad debe estar entre 18 y 100.';
        return '';
    }

    //-------------------------------------------
    // Guardamos el registro mediante POST o PUT
    //-------------------------------------------
    function guardar(evento) {
        // evitamos el comportamiento por defecto del formulario o del enlace
        evento.preventDefault();
        const datos = {
            nombre: vista.find('#nombre').val().trim(),
            email: vista.find('#email').val().trim(),
            telefono: vista.find('#telefono').val().trim(),
            edad: Number(vista.find('#edad').val()),
            rol: vista.find('#rol').val().trim()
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
            cargarUsuarios();
        }).catch(function () {
            vista.find('#errorModal').text('No se han podido guardar los datos.');
        }).finally(function () {
            vista.find('#formModal button[type=submit]').prop('disabled', false);
        });
    }

    //-------------------------------------------
    // Comprobamos las quejas asociadas antes de borrar el usuario
    //-------------------------------------------
    function borrarUsuario(id) {
        if (!confirm('¿Quieres borrar este registro?')) return;
        quejas.listar().then(function (datos) {
            for (const queja of datos) {
                // convertimos ambos ids a texto para compararlos aunque tengan tipos diferentes
                if (String(queja.usuarioId) === String(id)) {
                    alert('No puedes borrar un usuario que tiene quejas asignadas.');
                    return;
                }
            }
            return servicio.borrar(id).then(cargarUsuarios);
        }).catch(mostrarError);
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
        cargarUsuarios();
    });
    vista.find('#anterior').on('click', function () {
        pagina--;
        cargarUsuarios();
    });
    vista.find('#siguiente').on('click', function () {
        pagina++;
        cargarUsuarios();
    });

    //-------------------------------------------
    // Cargamos los componentes y asociamos los eventos del formulario
    //-------------------------------------------
    return cargarModal(vista).then(function () {
        return campoNumerico(vista.find('#campoEdad'), 'edad', 18, 100);
    }).then(function () {
        vista.find('#nuevo').prop('disabled', false).on('click', nuevaUsuario);
        vista.find('#formModal').on('submit', guardar);
        return cargarUsuarios();
    }).catch(mostrarError);
}
