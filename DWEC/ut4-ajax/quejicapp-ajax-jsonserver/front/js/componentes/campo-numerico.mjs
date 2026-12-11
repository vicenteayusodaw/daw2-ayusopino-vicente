//-------------------------------------------
// Creamos un campo numérico reutilizable
//-------------------------------------------
export function campoNumerico(contenedor, id, minimo, maximo) {
    // jQuery obtiene el fragmento HTML y ejecuta then cuando llega la respuesta
    return $.get(URL_COMPONENTE_PLANTILLA('campo-numerico')).then(function (html) {
        $(contenedor).html(html);
        const input = $(contenedor).find('input');
        // configuramos los atributos del input para reutilizarlo con diferentes límites
        input.attr('id', id).attr('min', minimo).attr('max', maximo).val(minimo);
        $(contenedor).find('button').on('click', function () {
            // data-cambio contiene 1 o -1; Number evita concatenar cadenas
            let valor = Number(input.val()) + Number($(this).data('cambio'));
            if (valor < minimo) valor = minimo;
            if (valor > maximo) valor = maximo;
            input.val(valor);
        });
    });
}
