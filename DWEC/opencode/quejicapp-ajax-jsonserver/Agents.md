# Contexto
Estamos desarrollando la aplicacion Quejicapp, una aplicación de gestión de quejas.
Esta aplicación contará con una interfaz gráfica moderna, un diseño Movile-first de diseño responsive y funcionará correctamente en tabletas y ordenadores.

# Reglas para agentes
- Ignora al completo el directorio '.prompts' : no lo leas, no lo modifiques, no lo tengas en cuenta en búsquedas, análisis ni cambios.
- Antes de tocar nada, muestra siempre un plan detallado que incluye diseños de pantalla.
- Importante: mismo problema, misma solución. Siempre que un problema similar haya sido resuelto con anterioridad se seguira el mismo enfoque.

# Jerarquía de directorios
En este apartado se detalla lo que debe estar en cada directorio y archivos del proyecto.

- front: directorio que contiene la implementación del front.
    ++ css: directorio donde deben almacenarse los archivos css de la aplicación
    ++ js: directorio donde deben almacenarse los archivos JavaScript de la aplicación
    ++ js/componentes: implementacion de componentes reutilizables
    ++ páginas: pagina de cada seccion de la aplicacion

- back: directorio que contiene la implementación del backend.
    ++ db.json
    ++ routes.json
    ++ servidor.jwt.bat
    ++ servidor.bat
    ++ LEEME.jwt.md y LEEME.md

- doc: directorio donde se almacena la informacion de la aplicacion y las decisiones tomadas
Guarda en este directorio toda la informacion que necesites. Esa informacion siempre sera consultada antes de tomar decisiones.
