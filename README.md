# Mini Blog API en Laravel

API REST monolítica hecha en Laravel para un mini blog con usuarios, posts, comentarios y likes. Usa una estructura MVC simple con controladores, modelos, form requests, resources, policies, migraciones, factories, seeders y tests de feature.

## Requisitos

- Docker y Docker Compose
- PHP 8.3 y Composer solo si se quieren ejecutar comandos fuera de Docker

## Levantar con Docker

Desde un clon limpio:

```bash
docker compose up --build
```

La aplicación queda disponible en:

```text
http://localhost:8000
```

Docker levanta PostgreSQL, espera a que la base esté disponible, ejecuta las migraciones y levanta el servidor HTTP de Laravel.

## Interfaz web

Hay una interfaz mínima en Blade + Tailwind expuesta por `GET /`:

```text
http://localhost:8000/
```

Consume los endpoints REST existentes desde el navegador y guarda el token de Sanctum en `localStorage` para la sesión actual. Las rutas de API siguen disponibles bajo `/api/*`.

## Configuración

El proyecto está preparado para levantarse sin configuración previa. No hace falta copiar archivos `.env`, generar claves ni cargar credenciales.

Los valores necesarios para el challenge están definidos directamente en los archivos de configuración de Laravel y en `docker-compose.yml`.

## Base de datos

La base de datos del proyecto es PostgreSQL, levantada por Docker Compose con el servicio `db`.

Este proyecto usa intencionalmente `databases/` en lugar del directorio estándar `database/` de Laravel:

```text
databases/
  migrations/
  factories/
  seeders/
```

Laravel está configurado en `bootstrap/app.php` con `useDatabasePath()`, y Composer mapea los namespaces de factories y seeders hacia esas carpetas personalizadas.

Ejecutar migraciones:

```bash
docker compose exec app php artisan migrate
```

Ejecutar seeders:

```bash
docker compose exec app php artisan db:seed
```

## Tests

```bash
docker compose exec app php artisan test
```

Comportamientos cubiertos:

- Un usuario autenticado puede crear posts.
- Un usuario no puede editar posts de otro usuario.
- Un usuario no puede dar like dos veces al mismo post.

## Endpoints disponibles

Públicos:

| Método | Endpoint | Descripción |
| --- | --- | --- |
| POST | `/api/register` | Registra un usuario y devuelve un token de Sanctum |
| POST | `/api/login` | Inicia sesión y devuelve un token de Sanctum |

Protegidos con `Authorization: Bearer <token>`:

| Método | Endpoint | Descripción |
| --- | --- | --- |
| GET | `/api/posts` | Lista paginada de posts con autor, cantidad de comentarios y cantidad de likes |
| POST | `/api/posts` | Crea un post |
| GET | `/api/posts/{post}` | Obtiene un post |
| PUT/PATCH | `/api/posts/{post}` | Actualiza un post propio del usuario autenticado |
| DELETE | `/api/posts/{post}` | Elimina un post propio del usuario autenticado |
| GET | `/api/posts/{post}/comments` | Lista los comentarios de un post |
| POST | `/api/posts/{post}/comments` | Crea un comentario |
| POST | `/api/posts/{post}/likes` | Da like a un post |
| DELETE | `/api/posts/{post}/likes` | Quita el like del usuario autenticado |

## Ejemplos de uso

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Juan","email":"juan@example.com","password":"password123"}'
```

```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"title":"Primer post","content":"Hola desde la API."}'
```

## Estructura del proyecto

```text
app/
  Http/Controllers/
  Http/Requests/
  Http/Resources/
  Models/
  Policies/
databases/
  migrations/
  factories/
  seeders/
routes/
  api.php
  web.php
tests/
  Feature/
```

## Optional Spring Boot bonus

El bonus opcional de Java + Spring Boot vive en `spring-bonus/` y está aislado de la API Laravel.

Requiere Java 17 o superior, Maven y acceso a Maven Central para descargar dependencias la primera vez. El bonus incluye configuración Maven local en `spring-bonus/.mvn/` para usar `spring-bonus/.m2-temp/` como repositorio local.

Ejecutarlo:

```bash
cd spring-bonus
mvn spring-boot:run
```

Endpoint expuesto:

```text
GET http://localhost:8081/api/posts/1/summary
```

Es un servicio mínimo y complementario para demostrar manejo básico de Spring Boot, sin base de datos, autenticación ni cambios sobre las rutas Laravel.

## Limitaciones

- El frontend incluido es mínimo y existe solo para consumir la API REST.
- No incluye panel de administración ni flujo de moderación.
- No incluye endpoints de revocación de tokens porque quedan fuera del alcance del challenge.
