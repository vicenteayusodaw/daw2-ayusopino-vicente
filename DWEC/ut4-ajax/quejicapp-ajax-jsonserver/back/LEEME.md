# Arrancar JSON Server

Necesitas Node.js y npm instalados en Windows. Abre una terminal en la carpeta back:

```bash
npm install
npm start
```

También puedes ejecutar `servidor.bat` con doble clic. Instala la dependencia si falta y arranca el servidor.

Abre http://localhost:3000/ para usar la aplicación. La misma instancia sirve el frontend y la API. No abras index.html mediante doble clic.

- http://localhost:3000/quejas: datos de quejas.
- http://localhost:3000/usuarios: datos de usuarios.

Para detener el servidor, pulsa Ctrl+C en la terminal. `db.json` contiene exclusivamente datos ficticios de prueba. JSON Server modifica este archivo al crear, editar o eliminar registros. No se ha implementado un backend propio ni autenticación real. No utilices datos personales reales ni publiques este servidor en Internet.

Si localhost no responde, prueba http://127.0.0.1:3000/. Si PowerShell bloquea npm.ps1, usa `npm.cmd install` y `npm.cmd start` o abre CMD.

## Arranque alternativo como en clase

`npm run api` inicia únicamente la API de JSON Server. En ese caso puedes usar Live Server para abrir `front/index.html`. La URL del backend se configura en `front/js/environment.js`. Se mantiene JSON Server 0.17.4 para utilizar los parámetros `_sort`, `_order`, `_page` y `_limit`.
