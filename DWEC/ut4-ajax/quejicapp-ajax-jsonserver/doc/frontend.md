# Quejicapp: adaptación a los ejemplos de clase

Se ha tomado como referencia el proyecto quejicapp-ajax-jsonserver y el ejemplo http.mjs de la UT4 del repositorio del profesor. Se conservan el CSS, los formularios HTML y las dos entidades de la versión anterior.

## Arranque

Desde back, ejecutar `npm install` una vez y `npm start` cada vez que se quiera iniciar el servidor. También se puede ejecutar servidor.bat. Abrir http://localhost:3000/. No abrir index.html con doble clic. Si se prefiere trabajar como en clase, `npm run api` inicia solo la API y se puede servir front con Live Server.

## Estructura

- front/index.html: único menú, cabecera, inicio de sesión de prueba y workspace.
- front/js/environment.js: dirección de la API y número de registros por página.
- front/js/app.js: appCargar carga el fragmento HTML con jQuery load e inicia su módulo.
- front/js/quejicApp.mjs: inicialización, eventos de navegación y sesión de demostración.
- front/paginas: un fragmento HTML y un módulo MJS por pantalla. La función iniciar se ejecuta cada vez que se abre la pantalla.
- front/js/lib/http.mjs: GET, POST, PUT y DELETE mediante fetch. Comprueba response.ok.
- front/js/servicios: un servicio por entidad, sin DOM. JSON.stringify convierte los datos a texto para POST y PUT.
- front/js/componentes: modal de Bootstrap y campo numérico reutilizables.
- front/css y front/img: estilos y logo.
- back/db.json: datos ficticios; JSON Server es una API de pruebas, no un backend propio.

## Qué explicar en la defensa

1. appCargar usa load para insertar la pantalla en workspace. Después import carga el módulo y se llama a iniciar. No se repiten menú ni cabecera.
2. cargarQuejas o cargarUsuarios llama al servicio con la página y el orden. JSON Server recibe _sort, _order, _page y _limit. X-Total-Count indica el total de registros. Se calcula el número de páginas con Math.ceil.
3. mostrarQuejas o mostrarUsuarios recorre los resultados y construye filas con jQuery y text().
4. Al pulsar Nuevo se limpia el formulario e idActual queda a null. Al pulsar Editar se rellenan los campos y se conserva el id. El HTML del formulario está en la página, no se genera en JavaScript.
5. guardar valida y elige POST o PUT. Se cierra el modal y se vuelve a consultar el servidor cuando termina.
6. borrarQueja o borrarUsuario confirma y realiza DELETE. La página actual se conserva si existe; si queda vacía se vuelve a la última disponible. No se permite borrar usuarios con quejas asignadas.
7. Los listados adicionales recorren los datos y muestran las filas que cumplen la condición. El alfabético y el de prioridad/rol se mantienen separados del CRUD.
8. modal.mjs carga modal.html y mueve los campos del formulario al modal. Se conserva Bootstrap 5 y confirm() para el borrado en lugar del diálogo del ejemplo del profesor. campo-numerico.mjs se reutiliza para edad y prioridad.
9. sessionStorage guarda solo un nombre de demostración. Cerrar sesión elimina ese nombre y vuelve al inicio. No hay contraseñas ni autenticación real.

## Pendiente y pruebas

Autenticación real (JWT) y backend propio, cuando lo solicite el profesor. JSON Server debe usarse solo localmente y con datos ficticios.

Se ha comprobado la sintaxis de JavaScript y se han probado las funciones HTTP y servicios con fetch simulado. No se han ejecutado pruebas completas de navegador: el entorno bloquea localhost. Tampoco se ha probado con una instalación real de JSON Server. En el ordenador del alumno, comprobar CRUD, orden, paginación, eliminación del último registro de una página, navegación repetida, listados, validaciones y cierre de sesión.

## Diseño y gráfica del panel

El menú lateral está en `front/index.html`: Bootstrap Offcanvas permite abrirlo en pantallas pequeñas. En escritorio permanece a la izquierda. `appCargar()` carga cada fragmento en `workspace` y marca su enlace activo.

La gráfica está en `front/paginas/cuadro_mandos.html` y `cuadro_mandos.mjs`. Se consultan las quejas con el servicio, se cuentan sus cuatro estados en un bucle y se calcula el porcentaje como cantidad * 100 / total. Si no existen quejas, el porcentaje es cero. jQuery cambia el ancho de las barras mediante `.css()`. No se utiliza Chart.js ni ninguna dependencia adicional.

Los módulos propios incluyen comentarios por bloques y explicaciones en las líneas más difíciles. Las librerías originales de Bootstrap y jQuery se conservan sin cambios. El acceso sigue siendo una demostración, sin JWT ni servidor de autenticación.
