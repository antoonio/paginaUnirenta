# Estructuración de ZIP para Hosting Compartido

Fecha: 2026-05-11
Contexto: El usuario solicitó el proyecto empaquetado en un archivo ZIP listo para subirse directamente a un hosting tradicional y que funcione al instante tras ser descomprimido, sin necesidad de configurar un `DocumentRoot` específico (como apuntar a `/public`).
Decisión: Se creó un archivo ZIP (`unirenta_listo_para_hosting.zip`) donde el contenido de la carpeta `public/` (incluyendo `index.php`, `.htaccess` y `assets/`) se ha movido a la raíz del paquete. La carpeta `src/` se mantiene en la raíz. El archivo `index.php` fue modificado de forma automática para ajustar la ruta requerida de `../src/views/home.php` a `src/views/home.php`.
Impacto (código/datos/rendimiento/seguridad):
- Código: 
  1. Modificación en las rutas de `require_once` del `index.php` empaquetado (el código original del repositorio se mantiene intacto).
  2. Eliminación de `index.html` para evitar colisiones de `DirectoryIndex` y errores de MIME type (`text/html` no ejecutable).
  3. Deshabilitación de carga de plugins dinámicos en `downloader-20260203.js` (`// loadLatestPluginsToHead();`) para evitar el error 404 con archivos no existentes de entorno `dev`.
- Seguridad: La carpeta `src/` queda a nivel de la raíz web, lo cual es común en hostings compartidos básicos.
Riesgos y mitigaciones: Acceso directo no deseado a la carpeta `src/` si el hosting no bloquea la lectura de directorios. Mitigación: los archivos en `src/` son de extensión `.php` y no exponen datos sensibles al ser interpretados por el servidor.
Pruebas realizadas (comandos/casos):
- Verificación del contenido empaquetado y actualización de rutas.
- Revisión de errores de consola (se resolvieron los errores de 404 del config y el `net::ERR_ABORTED` del JS).
Rollback: Eliminar el archivo ZIP generado.
