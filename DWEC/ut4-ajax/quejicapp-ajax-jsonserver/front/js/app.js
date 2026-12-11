"use strict";
//-------------------------------------------
// Definimos las rutas de páginas y componentes
//-------------------------------------------
const PAGINAS_ROOT = 'paginas';
const COMPONENTES_ROOT = 'js/componentes';

//-------------------------------------------
// Construimos la ruta de una página HTML
//-------------------------------------------
function URL_PAGINA(nombre) {
    return PAGINAS_ROOT + '/' + nombre + '.html';
}

//-------------------------------------------
// Construimos la ruta de una plantilla de componente
//-------------------------------------------
function URL_COMPONENTE_PLANTILLA(nombre) {
    return COMPONENTES_ROOT + '/' + nombre + '.html';
}

//-------------------------------------------
// Controlamos que no se carguen dos páginas a la vez
//-------------------------------------------
let cargando = false;

//-------------------------------------------
// Cargamos una página en el área de trabajo
//-------------------------------------------
function appCargar(nombre = 'cuadro_mandos') {
    if (!sessionStorage.getItem('usuarioDemo') || cargando) return;
    if ($('.modal-backdrop').length) return;
    cargando = true;
    // load descarga el HTML y lo coloca en workspace sin recargar la página completa
    $('#workspace').load(URL_PAGINA(nombre), function (texto, estado) {
        if (estado === 'error') {
            $('#workspace').text('No se ha podido cargar la página.');
            cargando = false;
            return;
        }
        $('#menu .nav-link').removeClass('active').removeAttr('aria-current');
        // buscamos el enlace que coincide con la página y lo marcamos como activo
        $('#menu .nav-link[data-pagina="' + nombre + '"]').addClass('active').attr('aria-current', 'page');
        // import dinámico: carga el módulo de la pantalla que acabamos de insertar
        import('../paginas/' + nombre + '.mjs')
            // ejecutamos iniciar después de cargar el módulo
            .then(modulo => modulo.iniciar())
            .catch(() => $('#workspace').text('No se ha podido iniciar la página.'))
            // finally desbloquea la navegación tanto si la carga funciona como si falla
            .finally(() => { cargando = false; });
    });
}
