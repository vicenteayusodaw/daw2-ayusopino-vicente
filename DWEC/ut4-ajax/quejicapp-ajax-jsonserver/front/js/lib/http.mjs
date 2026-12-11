//-------------------------------------------
// Exportamos las funciones HTTP utilizadas por los servicios
//-------------------------------------------
export { get, post, put, del };

//-------------------------------------------
// Comprobamos si la respuesta HTTP es correcta
//-------------------------------------------
function comprobar(response) {
    // fetch no rechaza automáticamente los errores HTTP; throw los envía al catch
    if (!response.ok) throw new Error('Error HTTP ' + response.status);
    return response;
}

//-------------------------------------------
// Consultamos datos mediante GET
//-------------------------------------------
function get(url) {
    return fetch(url, { method: 'GET' }).then(comprobar);
}

//-------------------------------------------
// Creamos un registro mediante POST
//-------------------------------------------
function post(url, texto) {
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: texto
    }).then(comprobar);
}

//-------------------------------------------
// Modificamos un registro mediante PUT
//-------------------------------------------
function put(url, texto) {
    return fetch(url, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: texto
    }).then(comprobar);
}

//-------------------------------------------
// Eliminamos un registro mediante DELETE
//-------------------------------------------
function del(url) {
    return fetch(url, { method: 'DELETE' }).then(comprobar);
}
