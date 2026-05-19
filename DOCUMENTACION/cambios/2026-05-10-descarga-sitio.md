# Descarga e integración de sitio React

Fecha: 2026-05-10
Contexto: Se requería descargar la página web desde `https://41ia1w.atoms.world/` y acomodarla en una estructura de PHP con buenas prácticas de programación.
Decisión: Se descargó el sitio web completo con sus assets (JavaScript y CSS) usando `wget`. Posteriormente, se organizó en una arquitectura estándar de PHP usando el patrón "Front Controller". Los assets se ubicaron en la carpeta `public/assets/`, el punto de entrada es `public/index.php`, y la vista (el HTML) se colocó en `src/views/home.php`. También se incluyó un archivo `.htaccess` para redirigir todas las solicitudes al `index.php`.
Impacto (código/datos/rendimiento/seguridad): 
- Código: Se creó una estructura base MVC básica (`public/`, `src/views/`).
- Rendimiento: Almacenado localmente, se evita la dependencia externa para la carga inicial de los archivos de Vite/React.
- Seguridad: Al usar `public/` como el document root, se protegen los archivos internos (`src/`) de accesos directos desde el navegador.
Riesgos y mitigaciones: El sitio es una SPA (Single Page Application) construida con React (exportada con Vite). Si requiere interactuar con una API en un dominio diferente, podrían surgir problemas de CORS. Mitigación: se debe configurar proxy o asegurar que el backend maneje CORS correctamente si es el caso.
Pruebas realizadas (comandos/casos): 
- Descarga y visualización de archivos correctamente formados.
Rollback: Eliminar las carpetas `public/`, `src/` y `DOCUMENTACION/`.
