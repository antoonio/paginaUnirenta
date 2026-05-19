# Dockerización del proyecto Unirenta

Fecha: 2026-05-10
Contexto: Se requería dockerizar el proyecto para unificar los entornos de desarrollo, pruebas y producción, cumpliendo con la política de "Docker-First".
Decisión: 
- Se creó un `Dockerfile` basado en `php:8.2-apache`, habilitando `mod_rewrite` y cambiando el Document Root a `/var/www/html/public`.
- Se implementó un `docker-compose.yml` que expone la aplicación en el puerto `8000` y monta el directorio local como volumen.
- Se añadió un endpoint en `/health` dentro de `public/index.php` para responder a los chequeos de estado (`HEALTHCHECK`) del contenedor de Docker.
Impacto (código/datos/rendimiento/seguridad): 
- Código: Modificación mínima en `index.php` para soportar la ruta `/health`.
- Rendimiento: Se facilita el despliegue local mediante contenedores, sin añadir carga extra de rendimiento gracias a la ligereza de `php-apache`.
- Seguridad: El contenedor no expone los directorios internos directamente, solo `public/`.
Riesgos y mitigaciones: Los permisos en volúmenes montados localmente podrían causar problemas de acceso (solucionado con usuario www-data en configuraciones de producción si es necesario).
Pruebas realizadas (comandos/casos): 
- Construcción de la imagen: `docker compose build`
- Arranque del contenedor: `docker compose up -d`
- Smoke test local: `curl -I http://localhost:8000/health` (debe regresar 200 OK)
Rollback: Eliminar `Dockerfile` y `docker-compose.yml`, además de la ruta `/health` en `index.php`.
