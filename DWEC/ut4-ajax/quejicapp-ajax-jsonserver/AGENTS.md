# Contexto

Quejicapp, proyecto de segundo de DAW para DWEC. Aplicación de gestión de quejas y usuarios. Priorizar código sencillo que se pueda explicar en la defensa.

# Reglas para agentes

- Ignora completamente .prompts; no lo leas ni lo modifiques.
- Antes de modificar archivos, presenta un plan y espera la aprobación del usuario.
- Mismo problema, misma solución. Reutiliza el código existente.
- Consulta doc y documenta las decisiones importantes.
- Implementa solo lo solicitado. No añadas dependencias innecesarias.
- Mantén el código sencillo y el diseño moderno, responsive y coherente.

# Tecnologías y convenciones

- HTML, CSS, Bootstrap 5, jQuery, módulos .mjs y JSON Server.
- Utiliza fetch para la API mediante lib/http.mjs, then y catch para las promesas, y jQuery para DOM, eventos y carga de HTML con load.
- Variables y funciones descriptivas en español; const y let; comentarios sencillos en español. Usa bloques de comentarios con el formato siguiente y explica las líneas difíciles sin comentar cada instrucción.

```javascript
//-------------------------------------------
// Explicación
//-------------------------------------------
```
- Separa HTML, CSS, lógica de página y comunicación con el servidor.
- Reutiliza las librerías y componentes comunes. Mantén un módulo independiente por página y entidad. No crees gestores CRUD genéricos. Usa formularios HTML normales y text() de jQuery para los datos.
- No utilices React, Angular, Vue, TypeScript ni otros frameworks.

# Directorios

- front/css: hojas de estilos.
- front/img: imágenes.
- front/js/componentes: componentes reutilizables, con HTML y MJS separados cuando corresponda.
- front/js/servicios: operaciones de datos sin manipular el DOM.
- front/js/lib: librerías y funciones HTTP comunes.
- front/js/environment.js: URLs y configuración de paginación.
- front/js/app.js: función appCargar y navegación con workspace.
- front/js/quejicApp.mjs: inicialización y sesión de demostración.
- front/paginas: fragmentos HTML y módulos con función iniciar, uno por pantalla.
- back: instalación y configuración de JSON Server, datos ficticios. No añadir backend personalizado ni autenticación real hasta que se solicite.
- doc: documentación.

# Requisitos

- Entidades con id, campos numéricos y texto.
- Borrado directo mediante DELETE, CRUD, orden ascendente y descendente, paginación de cinco registros mediante los parámetros de JSON Server 0.17.4.
- Creación y modificación en un modal reutilizable, validaciones JavaScript.
- Borrado con confirmación y recarga de la página de resultados correspondiente.
- Dos listados adicionales por entidad y componentes visuales reutilizables.
- Menú, cierre de sesión, diseño responsive.
- El acceso actual es de demostración; no confundirlo con autenticación real.

# Comprobaciones

Comprueba la sintaxis, las peticiones y las funcionalidades anteriores. Explica los cambios y cómo probarlos. No afirmes que se han ejecutado pruebas si no se han realizado.
