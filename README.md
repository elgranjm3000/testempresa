# TestEmpresa — Sistema de Biblioteca (Laravel)

Aplicación web para gestionar **libros y categorías**, construida con **Laravel 13** y **MySQL**. Incluye dos interfaces:

- **Web (Blade)**: listado, alta, edición y baja de libros; filtro por categoría; gestión de categorías.
- **API REST (JSON)**: CRUD de libros bajo `/api/books`.

---

## Índice

1. [Funcionalidades](#1-funcionalidades)
2. [Requisitos](#2-requisitos)
3. [Descargar el proyecto](#3-descargar-el-proyecto)
4. [Instalación paso a paso](#4-instalación-paso-a-paso)
5. [Variables de entorno principales](#5-variables-de-entorno-principales)
6. [Rutas web y API](#6-rutas-web-y-api)
7. [Datos de ejemplo (seeders)](#7-datos-de-ejemplo-seeders)
8. [Arquitectura del proyecto](#8-arquitectura-del-proyecto)
9. [Comandos útiles](#9-comandos-útiles)
10. [Pruebas](#10-pruebas)
11. [Solución de problemas](#11-solución-de-problemas)
12. [Notas de seguridad y producción](#12-notas-de-seguridad-y-producción)
13. [Licencia](#13-licencia)

---

## 1. Funcionalidades

| Módulo | Detalle |
|---|---|
| Libros | Crear, listar, editar y eliminar libros con título, autor, descripción, año de publicación y categoría |
| Categorías | Crear, listar y eliminar categorías (no permite borrar una categoría con libros asociados) |
| Filtro | Listado de libros filtrable por categoría |
| Validación | Form Requests con reglas y mensajes en español |
| API REST | `GET`, `POST`, `PUT` y `DELETE` sobre `/api/books` con respuestas JSON |
| Datos de prueba | Seeders de categorías y libros (idempotentes) |

---

## 2. Requisitos

| Herramienta | Versión mínima | Obligatorio |
|---|---|---|
| PHP | 8.3 | Sí |
| Composer | 2.x | Sí |
| MySQL | 5.7 (o MariaDB 10.3+) | Sí |
| Node.js + npm | 20.19+ o 22.12+ | No (solo para compilar assets de Vite) |
| Git | Cualquiera reciente | No (solo si clonas el repositorio) |

### Extensiones de PHP necesarias

`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`/`dom`, `ctype`, `json`, `curl`, `fileinfo`, `bcmath`.

Verifica tu entorno:

```sh
php -v        # debe ser 8.3 o superior
composer -V
mysql --version
```

Si necesitas instalar PHP, puedes usar el instalador oficial de [php.new](https://php.new) o los paquetes de tu sistema operativo.

> Si tu PHP es anterior a 8.3, Composer mostrará un error indicando que las dependencias requieren `>= 8.3.0`. Actualiza PHP antes de continuar.

---

## 3. Descargar el proyecto

### Si recibiste un archivo ZIP

1. Descarga el `.zip`.
2. Descomprímelo; obtendrás la carpeta `testempresa/`.
3. Abre una terminal dentro de esa carpeta y continúa en la [sección 4](#4-instalación-paso-a-paso).

### Si el proyecto está en un repositorio Git

```sh
git clone <URL-del-repositorio> testempresa
cd testempresa
```

---

## 4. Instalación paso a paso

### 4.1 Instalar dependencias de PHP

```sh
cd testempresa
composer install
```

Si estás en Linux y ejecutas como `root`, Composer puede pedir confirmación:

```sh
COMPOSER_ALLOW_SUPERUSER=1 composer install
```

### 4.2 Crear el archivo `.env`

Copia la plantilla:

```sh
# Linux / macOS
cp .env.example .env

# Windows (CMD)
copy .env.example .env
```

Abre `.env` y ajusta estas variables:

```ini
APP_NAME="TestEmpresa"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=es
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=testempresa
DB_USERNAME=laravel
DB_PASSWORD=UnaClaveSegura123

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

Notas:

- `APP_KEY` se genera automáticamente en el paso 4.4.
- Ajusta `DB_USERNAME` y `DB_PASSWORD` con las credenciales de tu MySQL (o usa `root` si lo prefieres en desarrollo).
- El archivo `.env` contiene credenciales y **no debe subirse a Git**.

### 4.3 Crear la base de datos y el usuario

Opción recomendada (usuario dedicado):

```sh
mysql -u root -p
```

Dentro de la consola de MySQL:

```sql
CREATE DATABASE IF NOT EXISTS testempresa
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'laravel'@'localhost' IDENTIFIED BY 'UnaClaveSegura123';
GRANT ALL PRIVILEGES ON testempresa.* TO 'laravel'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

También puedes crear la base desde un cliente gráfico como phpMyAdmin, DBeaver o MySQL Workbench. En ese caso, asegúrate de que el usuario configurado en `.env` tenga permisos sobre `testempresa`.

### 4.4 Generar la clave de la aplicación

```sh
php artisan key:generate
```

Este comando escribe `APP_KEY` en el `.env`. Sin esta clave, la aplicación no arranca.

### 4.5 Crear las tablas y cargar los datos de ejemplo

```sh
php artisan migrate --seed
```

Esto ejecuta las migraciones y luego los seeders (`CategorySeeder` y `BookSeeder`). En una instalación limpia quedarán **5 categorías** y **6 libros** de ejemplo.

Si solo quieres las tablas, sin datos:

```sh
php artisan migrate
```

### 4.6 Permisos de escritura (Linux / macOS)

Laravel necesita escribir en `storage/` y `bootstrap/cache/`:

```sh
chmod -R ug+rwX storage bootstrap/cache
```

Si tu servidor web usa otro usuario (por ejemplo `www-data`):

```sh
sudo chown -R www-data:www-data storage bootstrap/cache
```

En Windows normalmente no es necesario.

### 4.7 Ejecutar la aplicación

```sh
php artisan serve
```

Abre en el navegador:

- Aplicación: http://127.0.0.1:8000
- Libros: http://127.0.0.1:8000/books
- Categorías: http://127.0.0.1:8000/categories
- API: http://127.0.0.1:8000/api/books
- Health check: http://127.0.0.1:8000/up

Si el puerto `8000` está ocupado:

```sh
php artisan serve --port=8081
```

Para acceder desde otro dispositivo de la red local:

```sh
php artisan serve --host=0.0.0.0 --port=8000
```

### 4.8 Opcional: compilar los assets de Vite

Solo es necesario para la página de bienvenida. Las vistas de libros y categorías usan CSS embebido y funcionan sin este paso.

```sh
npm install
npm run build
```

Durante el desarrollo con recarga automática:

```sh
npm run dev
```

---

## 5. Variables de entorno principales

Archivo: `.env`

| Variable | Ejemplo | Descripción |
|---|---|---|
| `APP_NAME` | `TestEmpresa` | Nombre de la aplicación |
| `APP_ENV` | `local` / `production` | Entorno de ejecución |
| `APP_KEY` | (generada) | Clave de cifrado; se genera con `php artisan key:generate` |
| `APP_DEBUG` | `true` / `false` | Muestra detalles de errores. En producción: `false` |
| `APP_URL` | `http://localhost:8000` | URL base de la aplicación |
| `APP_LOCALE` | `es` | Idioma de la aplicación |
| `DB_CONNECTION` | `mysql` | Driver de base de datos |
| `DB_HOST` | `127.0.0.1` | Host de MySQL |
| `DB_PORT` | `3306` | Puerto de MySQL |
| `DB_DATABASE` | `testempresa` | Nombre de la base de datos |
| `DB_USERNAME` | `laravel` | Usuario de base de datos |
| `DB_PASSWORD` | (tu contraseña) | Contraseña de base de datos |
| `SESSION_DRIVER` | `database` | Sesiones almacenadas en base de datos |
| `CACHE_STORE` | `database` | Caché en base de datos |
| `QUEUE_CONNECTION` | `database` | Cola en base de datos (no se usa activamente) |

Después de cambiar `.env`, si los valores no se reflejan:

```sh
php artisan config:clear
```

---

## 6. Rutas web y API

### Rutas web (`routes/web.php`)

| Método | Ruta | Acción |
|---|---|---|
| `GET` | `/` | Página de bienvenida |
| `GET` | `/books` | Listado de libros (filtro opcional `?category=ID`) |
| `GET` | `/books/create` | Formulario de creación |
| `POST` | `/books` | Guardar libro |
| `GET` | `/books/{id}/edit` | Formulario de edición |
| `PUT/PATCH` | `/books/{id}` | Actualizar libro |
| `DELETE` | `/books/{id}` | Eliminar libro |
| `GET` | `/categories` | Listado y alta de categorías |
| `POST` | `/categories` | Crear categoría |
| `DELETE` | `/categories/{id}` | Eliminar categoría (solo si no tiene libros) |

### API (`routes/api.php`)

| Método | Ruta | Descripción |
|---|---|---|
| `GET` | `/api/books` | Lista libros (`?category=ID` para filtrar) |
| `POST` | `/api/books` | Crea un libro |
| `PUT` | `/api/books/{id}` | Actualiza un libro |
| `DELETE` | `/api/books/{id}` | Elimina un libro |

Códigos de respuesta:

| Situación | Código |
|---|---|
| Consulta, edición o borrado correcto | `200` |
| Libro creado | `201` |
| Validación fallida | `422` (incluye `errors`) |
| Libro no encontrado | `404` |
| Método no permitido | `405` |

### Ejemplos con `curl`

```sh
# Listar
curl http://127.0.0.1:8000/api/books

# Filtrar por categoría
curl "http://127.0.0.1:8000/api/books?category=1"

# Crear
curl -X POST http://127.0.0.1:8000/api/books \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"El principito","author":"Antoine de Saint-Exupéry","description":"Un clásico","published_year":1943,"category_id":1}'

# Actualizar
curl -X PUT http://127.0.0.1:8000/api/books/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"El principito","author":"Antoine de Saint-Exupéry","published_year":1943,"category_id":1}'

# Eliminar
curl -X DELETE http://127.0.0.1:8000/api/books/1 \
  -H "Accept: application/json"
```

Reglas de validación: `title` y `author` requeridos (mínimo 3 caracteres), `published_year` entre 1000 y el año actual, `category_id` debe existir.

---

## 7. Datos de ejemplo (seeders)

`php artisan migrate --seed` ejecuta:

- **`CategorySeeder`**: crea las categorías `Novela`, `Ciencia ficción`, `Historia`, `Tecnología` y `Poesía`.
- **`BookSeeder`**: crea 6 libros de ejemplo asociados a esas categorías.
- **`DatabaseSeeder`**: invoca ambos seeders.

En una instalación limpia verás **5 categorías** y **6 libros**.

Los seeders usan `firstOrCreate`, por lo que son **idempotentes**: ejecutarlos varias veces no duplica registros.

```sh
# Ejecutar todos los seeders
php artisan db:seed

# Ejecutar solo uno
php artisan db:seed --class=BookSeeder
```

> `php artisan migrate:fresh --seed` borra todas las tablas de la base `testempresa` y las vuelve a crear con datos de ejemplo. Úsalo solo en desarrollo.

---

## 8. Arquitectura del proyecto

### Estructura

```
testempresa/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/BookController.php   # API JSON
│   │   │   ├── BookController.php       # CRUD web
│   │   │   ├── CategoryController.php   # Categorías
│   │   │   └── Controller.php
│   │   └── Requests/                    # Validación (Form Requests)
│   │       ├── StoreBookRequest.php
│   │       ├── UpdateBookRequest.php
│   │       └── StoreCategoryRequest.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Category.php
│   │   └── User.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/app.php
├── config/
├── database/
│   ├── factories/UserFactory.php
│   ├── migrations/
│   └── seeders/
├── public/
│   └── index.php
├── resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json / composer.lock
├── package.json
└── vite.config.js
```

### Modelo de datos

**`categories`**

| Campo | Tipo | Restricción |
|---|---|---|
| `id` | bigint unsigned | PK |
| `name` | varchar(255) | `UNIQUE`, obligatorio |
| `created_at` / `updated_at` | timestamp | |

**`books`**

| Campo | Tipo | Restricción |
|---|---|---|
| `id` | bigint unsigned | PK |
| `title` | varchar(255) | obligatorio |
| `author` | varchar(255) | obligatorio |
| `description` | text | nullable |
| `published_year` | smallint unsigned | obligatorio |
| `category_id` | bigint unsigned | FK → `categories.id`, `RESTRICT` al borrar |
| `created_at` / `updated_at` | timestamp | |

### Características técnicas

- **MVC**: modelos, vistas Blade, controladores web y de API, rutas separadas.
- **Migraciones**: esquema versionado con clave foránea y nombre de categoría único.
- **Seeders**: datos de ejemplo reproducibles e idempotentes.
- **Form Requests**: validación centralizada con mensajes en español.
- **Eloquent**: relaciones `Book belongsTo Category` / `Category hasMany Books`, *eager loading* (`with`, `withCount`) para evitar consultas N+1, `findOrFail`, `$fillable` y `casts`.
- **HTTP**: respuestas JSON con códigos `200/201/422/404/405`; los errores de la API siempre se devuelven en JSON.

---

## 9. Comandos útiles

```sh
# Listar rutas
php artisan route:list

# Estado de las migraciones
php artisan migrate:status

# Ejecutar migraciones y seeders desde cero (destructivo)
php artisan migrate:fresh --seed

# Consola interactiva
php artisan tinker

# Limpiar cachés
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Formatear código (Laravel Pint)
./vendor/bin/pint
```

Logs de la aplicación:

```sh
tail -f storage/logs/laravel.log
```

---

## 10. Pruebas

```sh
php artisan test
```

La configuración de PHPUnit (`phpunit.xml`) usa SQLite en memoria, por lo que **no modifica la base MySQL**. Actualmente existen solo las pruebas de ejemplo de Laravel.

---

## 11. Solución de problemas

| Problema | Causa / Solución |
|---|---|
| `Composer detected issues... requires PHP >= 8.3` | Tu PHP es anterior a 8.3. Actualízalo o usa una versión 8.3+. |
| `could not find driver` | Falta la extensión `pdo_mysql`. Habilítala en el `php.ini`. |
| `SQLSTATE[HY000] [2002] Connection refused` | MySQL no está iniciado o `DB_HOST`/`DB_PORT` son incorrectos. |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o contraseña incorrectos en `.env`, o el usuario no tiene permisos sobre la base. |
| `SQLSTATE[HY000] [1049] Unknown database 'testempresa'` | La base no existe. Créala (paso 4.3). |
| Error **500** o *"Permission denied"* en `storage` | Aplica permisos a `storage` y `bootstrap/cache` (paso 4.6) y revisa `storage/logs/laravel.log`. |
| **419 Page Expired** al enviar un formulario | Falta el token CSRF. Usa los formularios de la app (incluyen `@csrf`) y asegúrate de que las cookies y sesiones estén habilitadas. |
| `No application encryption key has been specified` | Ejecuta `php artisan key:generate`. |
| Los cambios en `.env` no se aplican | Ejecuta `php artisan config:clear`. |
| *"Vite manifest not found"* en la página de bienvenida | Compila los assets con `npm install && npm run build` (paso 4.8) o usa las vistas de libros, que no dependen de Vite. |
| El puerto `8000` está ocupado | Usa `php artisan serve --port=8081`. |
| Composer: *"Do not run Composer as root"* | Ejecuta `COMPOSER_ALLOW_SUPERUSER=1 composer install` o evita usar `sudo`. |
| Página en blanco o error 500 sin detalles | Revisa `storage/logs/laravel.log` y activa temporalmente `APP_DEBUG=true`. |

---

## 12. Notas de seguridad y producción

Este proyecto está pensado para **desarrollo local**. Antes de publicarlo en un servidor:

1. **Cambia todas las contraseñas** (MySQL y usuario de la aplicación).
2. Define `APP_ENV=production` y **`APP_DEBUG=false`** para no exponer detalles de errores.
3. Usa un **usuario de base de datos dedicado** (no `root`) con permisos solo sobre `testempresa`.
4. No subas `.env` a Git; distribúyelo por un canal seguro.
5. La **API no tiene autenticación** en esta versión. Si va a estar expuesta, agrega autenticación (Sanctum/Passport) y limita CORS.
6. Configura **HTTPS** en tu servidor web.
7. Considera añadir paginación y *rate limiting* en la API, y respaldos periódicos de la base de datos.
8. No ejecutes `migrate:fresh` ni cargues datos de ejemplo en producción.

---

## 13. Licencia

El proyecto sigue la licencia **MIT** de Laravel. Consulta el archivo `LICENSE` para más detalles.
