# POC MVC con PHP

Prueba de concepto del patrón MVC con PHP, Apache y Docker.

## Requisitos

- Docker Desktop
- Docker Compose

En Windows 11 se recomienda utilizar Docker Desktop con el backend WSL 2.

## Iniciar la aplicación

Desde la raíz del proyecto:

```bash
docker compose up --build
```

La aplicación estará disponible en:

```text
http://localhost:8080
```

También se puede utilizar el script:

```bash
./herramientas/iniciar.sh
```

## Detener la aplicación

```bash
docker compose down
```

O mediante el script:

```bash
./herramientas/detener.sh
```

## Estructura principal

```text
public/             Recursos accesibles desde el navegador
app/controladores/  Controladores MVC
app/vistas/         Vistas de la aplicación
app/modelos/        Modelos de datos
app/servicios/      Lógica de servicios
config/             Configuración de la aplicación
datos/              Datos locales
docker/             Configuración de Apache
herramientas/       Scripts auxiliares
docs/               Documentación del proyecto
```

`public/index.php` actúa como front controller. Apache utiliza `public/` como
document root, por lo que el resto del código no se expone directamente.

## Ejecución sin conexión

La aplicación puede ejecutarse sin conexión después de descargar la imagen base
y construir el contenedor al menos una vez:

```bash
docker compose up --build
```

Será necesario disponer de conexión si se cambia la imagen base o se añaden
dependencias que deban descargarse durante la construcción.
