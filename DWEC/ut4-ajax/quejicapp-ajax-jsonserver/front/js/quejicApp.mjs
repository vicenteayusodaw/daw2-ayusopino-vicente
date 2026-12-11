//-------------------------------------------
// Comprobamos si hay una sesión de demostración
//-------------------------------------------
const usuario = sessionStorage.getItem('usuarioDemo');

if (usuario) {
    $('#nombreSesion').text(usuario);
    $('#cerrarSesion').removeClass('d-none');
    appCargar('cuadro_mandos');
} else {
    $('#menu .navbar-nav').hide();
    $('#inicioSesion').prop('hidden', false);
}

//-------------------------------------------
// Gestionamos la navegación desde los enlaces
//-------------------------------------------
// delegamos el evento en document para que también funcionen los enlaces cargados después
$(document).on('click', '[data-pagina]', function (evento) {
    // evitamos el comportamiento por defecto del formulario o del enlace
    evento.preventDefault();
    appCargar($(this).data('pagina'));
    // cerramos el menú desplegable después de elegir una pantalla en móvil
    // obtenemos el menú móvil si ya fue abierto; en escritorio puede no existir
    const menu = bootstrap.Offcanvas.getInstance(document.getElementById('menu'));
    if (menu) menu.hide();
});

//-------------------------------------------
// Validamos y guardamos el acceso de demostración
//-------------------------------------------
$('#formLogin').on('submit', function (evento) {
    // evitamos el comportamiento por defecto del formulario o del enlace
    evento.preventDefault();
    const nombre = $('#nombreLogin').val().trim();
    if (nombre.length < 2) {
        $('#errorLogin').text('Introduce tu nombre.');
        return;
    }
    // sessionStorage mantiene el nombre durante la sesión de esta pestaña; no autentica al usuario
    sessionStorage.setItem('usuarioDemo', nombre);
    location.reload();
});

//-------------------------------------------
// Cerramos la sesión y volvemos al inicio
//-------------------------------------------
$('#cerrarSesion').on('click', function () {
    // eliminamos el nombre guardado para cerrar el acceso de demostración
    sessionStorage.removeItem('usuarioDemo');
    location.href = 'index.html';
});
