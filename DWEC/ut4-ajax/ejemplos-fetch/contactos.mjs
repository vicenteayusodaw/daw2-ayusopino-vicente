import * as http from '../ejemplos-fetch/http.mjs';

const salida = document.getElementById('contactos');
const url = 'http://localhost:3000/contactos';

http.get(url)
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        return response.json();
    })
    .then(contactos => {
        for (const contacto of contactos) {
            const parrafo = document.createElement('p');
            parrafo.textContent = contacto.nombre;
            salida.appendChild(parrafo);
        }
    })
    .catch(error => {
        salida.textContent = 'No se pudieron cargar los contactos.';
        console.error('Error:', error);
    });