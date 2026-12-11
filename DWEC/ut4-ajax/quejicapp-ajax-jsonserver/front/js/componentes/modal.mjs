//-------------------------------------------
// Cargamos el HTML del modal y colocamos el formulario
//-------------------------------------------
export function cargarModal(vista) {
    // jQuery obtiene el fragmento HTML y ejecuta then cuando llega la respuesta
    return $.get(URL_COMPONENTE_PLANTILLA('modal')).then(function (html) {
        vista.find('#contenedorModal').html(html);
        // append mueve el formulario existente al interior del modal
        vista.find('#camposModal').append(vista.find('#camposFormulario'));
        vista.find('#camposFormulario').removeAttr('hidden');
    });
}

//-------------------------------------------
// Preparamos y mostramos el modal
//-------------------------------------------
export function abrirModal(vista, titulo) {
    vista.find('#tituloModal').text(titulo);
    vista.find('#errorModal').text('');
    // Bootstrap reutiliza la instancia del modal o la crea si aún no existe
    bootstrap.Modal.getOrCreateInstance(vista.find('#modalApp')[0]).show();
}

//-------------------------------------------
// Cerramos el modal de Bootstrap
//-------------------------------------------
export function cerrarModal(vista) {
    // Bootstrap reutiliza la instancia del modal o la crea si aún no existe
    bootstrap.Modal.getOrCreateInstance(vista.find('#modalApp')[0]).hide();
}
