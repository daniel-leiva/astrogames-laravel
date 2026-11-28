# AstroGames Laravel

Portal web y foro de videojuegos desarrollado con Laravel para la gestión y consulta de noticias, reseñas, guías, eventos, catálogo de videojuegos y comentarios entre usuarios.

## Vista previa

| Inicio de sesión y registro | Panel principal y noticias |
| :---: | :---: |
| ![Inicio de sesión y registro](docs/screenshots/Diapositiva19.JPG) | ![Panel principal y noticias](docs/screenshots/Diapositiva20.JPG) |
| **Catálogo de videojuegos y detalle** | **Comentarios y manual de usuario** |
| ![Catálogo de videojuegos y detalle](docs/screenshots/Diapositiva21.JPG) | ![Comentarios y manual de usuario](docs/screenshots/Diapositiva22.JPG) |

## Características principales

- Autenticación y gestión de perfil de usuarios con Laravel Jetstream, Fortify y Sanctum (registro, inicio de sesión, verificación de correo, sesiones y autenticación de dos factores).
- Control de acceso por rol (`is_admin` e `is_autor` en `users`) para habilitar acciones de publicación y edición en vistas.
- Gestión CRUD de **Noticias** y **Guías** (sobre la tabla `posts` diferenciada por `tipo_post`) con subida de portada y sección de comentarios (`comentario__posts`).
- Gestión CRUD de **Reviews** con calificación, conclusión, portada y comentarios propios (`comentario__reviews`).
- Gestión CRUD de **Eventos** y **Catálogo de Videojuegos** con tablas auxiliares (género, clasificación, plataforma, desarrollador, idioma y tipo de lista).

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel Jetstream (`^2.10`), Laravel Fortify, Laravel Sanctum (`^3.0`), Livewire (`^2.5`)
- **Frontend:** Blade, Tailwind CSS (`^3.1.0`), Alpine.js (`^3.0.6`), Bootstrap 5 (CDN), Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (migraciones Eloquent relacionales)
- **Localización:** `amendozaaguiar/laraveles-spanish-for-jetstream` (`^1.6`)

## Contexto y estado del proyecto

Proyecto académico desarrollado como portal informativo y foro temático de videojuegos con Laravel; no está preparado para producción.

Limitaciones y observaciones comprobadas en el código actual:
- Las rutas de contenido (`/noticias`, `/reviews`, `/guias`, `/eventos`, `/videojuegos`) exigen autenticación (`auth:sanctum` y `verified`), pero la verificación de permisos de administrador (`is_admin`) se aplica en las vistas Blade y no mediante middleware/policies en los controladores.
- Los controladores `TarjetaClienteController` y `MetodoPagoController` están vacíos sin rutas asignadas, y no se incluyen seeders con datos iniciales ni pruebas personalizadas fuera de la suite base de Jetstream.
- Los recursos gráficos almacenados en `public/imagenes/` corresponden a portadas y material promocional de videojuegos comerciales utilizados únicamente con fines académicos de demostración.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
