//-------------------------------------------
// Importamos las funciones necesarias
//-------------------------------------------
import * as http from '../lib/http.mjs';

//-------------------------------------------
// Obtenemos todos los registros del servidor
//-------------------------------------------
export function listar() {
    // response.json() devuelve una promesa con los datos ya convertidos
    return http.get(URL_USUARIOS).then(response => response.json());
}

//-------------------------------------------
// Consultamos una página ordenada de registros
//-------------------------------------------
export function listarPagina(pagina, orden) {
    // los parámetros _sort, _order, _page y _limit los procesa JSON Server 0.17.4
    return http.get(URL_USUARIOS + '?_sort=nombre&_order=' + orden +
        '&_page=' + pagina + '&_limit=' + TABLA_REGISTROS_POR_PAGINA);
}

//-------------------------------------------
// Enviamos los datos del nuevo registro
//-------------------------------------------
export function crear(datos) {
    // convertimos el objeto JavaScript en texto JSON para enviarlo a la API
    return http.post(URL_USUARIOS, JSON.stringify(datos));
}

//-------------------------------------------
// Enviamos los cambios del registro seleccionado
//-------------------------------------------
export function modificar(id, datos) {
    // convertimos el objeto JavaScript en texto JSON para enviarlo a la API
    return http.put(URL_USUARIOS + '/' + id, JSON.stringify(datos));
}

//-------------------------------------------
// Borramos el registro identificado por su id
//-------------------------------------------
export function borrar(id) {
    return http.del(URL_USUARIOS + '/' + id);
}
