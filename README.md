# Activitat 1 — Consum i integració d'una API externa
**Mòdul 0613 – Desenvolupament web en entorn servidor**  
**Tema 5 | Professor: Carlos Vacas | Grup: 2n**

---

## Descripción del proyecto

Aplicación web que consume la API externa [JSONPlaceholder](https://jsonplaceholder.typicode.com/posts) implementando todos los métodos HTTP (GET, POST, PUT, DELETE), procesa datos JSON y los integra con una base de datos propia mediante un sistema de favoritos.

---

## Estructura del proyecto

```
proyecto/
├── api-client/              # Parte 1 — PHP puro con cURL
│   ├── config.php
│   ├── curl_client.php
│   └── index.php
└── mi-proyecto/             # Partes 2 y 3 — Laravel
    ├── app/Http/Controllers/PostApiController.php
    ├── app/Models/Favourite.php
    ├── database/migrations/
    ├── resources/views/posts/
    │   ├── index.blade.php
    │   └── favourites.blade.php
    └── routes/
        ├── web.php
        └── api.php
```

---

## Tecnologías utilizadas

- PHP 8.5
- Laravel 13
- SQLite
- cURL
- JSONPlaceholder API
- Postman

---

## Parte 1 — Consumo API con PHP y cURL

### Cómo ejecutar

```bash
cd api-client
php -S localhost:8000
```

### Explicación de los métodos HTTP

#### GET — Listar posts
El método GET se utiliza para recuperar datos del servidor sin modificarlos. Se envía una petición a `/posts` y la API devuelve una lista de recursos en formato JSON. Es el método más básico y seguro ya que no altera ningún dato.

**Petición:** `GET http://localhost:8000?action=list&limit=5`

![](capturas/GET-ListarPosts.png)

---

#### GET por ID
Igual que el anterior pero añadiendo el identificador del recurso en la URL. La API devuelve únicamente el post que coincide con ese ID. Si no existe devuelve un error 404.

**Petición:** `GET http://localhost:8000?action=show&id=1`

![](capturas/GET-PorID.png)

---

#### POST — Crear
El método POST envía datos al servidor para crear un nuevo recurso. Los datos viajan en el cuerpo (body) de la petición en formato JSON, no en la URL. Una respuesta correcta devuelve el código HTTP **201 Created** junto con el objeto creado.

**Petición:** `POST http://localhost:8000?action=create`

```json
{
  "title": "Mi post de prueba",
  "body": "Contenido del post",
  "userId": 1
}
```

![](capturas/POST-CrearPost.png)

---

#### PUT — Modificar
El método PUT reemplaza completamente un recurso existente. Se indica el ID en la URL y se envía el objeto completo actualizado en el body JSON. Una respuesta correcta devuelve el código **200 OK** con el objeto modificado.

**Petición:** `PUT http://localhost:8000?action=update&id=1`

```json
{
  "title": "Título modificado",
  "body": "Contenido actualizado",
  "userId": 1
}
```

![](capturas/PUT-ModificarPost.png)

---

#### DELETE — Eliminar
El método DELETE solicita al servidor que elimine el recurso indicado en la URL. No requiere body. Una respuesta correcta devuelve el código **200 OK** con un objeto vacío `{}`, confirmando que el recurso fue eliminado.

**Petición:** `DELETE http://localhost:8000?action=delete&id=1`

![](capturas/DELETE-EliminarPost.png)

---

## Parte 2 — Consumo API con Laravel

### Cómo ejecutar

```bash
cd mi-proyecto
php artisan serve
```

Laravel utiliza la clase `Http::` para realizar las peticiones a la API externa, que internamente gestiona las conexiones HTTP de forma más limpia y expresiva que cURL.

### Endpoints disponibles

| Método | URL | Descripción |
|--------|-----|-------------|
| GET | `/api/posts` | Lista posts (vista Blade) |
| GET | `/api/posts/{id}` | Obtiene un post concreto |
| POST | `/api/posts` | Crea un nuevo post |
| PUT | `/api/posts/{id}` | Modifica un post |
| DELETE | `/api/posts/{id}` | Elimina un post |

## Parte 3 — Aplicación híbrida (API + Base de datos propia)

### Descripción

Aplicación Laravel que combina el consumo de la API externa con un sistema de favoritos guardado en una base de datos SQLite propia. Esto demuestra la integración de datos externos con datos propios en una misma aplicación.

### Funcionalidades implementadas

- ✅ Mostrar posts obtenidos de la API externa
- ✅ Guardar posts como favoritos en la BD propia
- ✅ Mostrar qué posts están marcados como favoritos
- ✅ Evitar duplicados (a nivel de código y de base de datos)
- ✅ Eliminar favoritos *(opcional)*
- ✅ Filtrar posts por título en tiempo real *(opcional)*
- ✅ Interfaz mejorada *(opcional)*

### Base de datos

La tabla `favourites` se crea con la migración de Laravel:

```bash
php artisan migrate
```

| Campo | Tipo | Descripción |
|-------|------|-------------|
| id | integer | Clave primaria |
| post_id | integer (unique) | ID del post en la API externa |
| title | string | Título del post guardado |
| created_at | timestamp | Fecha de guardado |

### Endpoints de favoritos

| Método | URL | Descripción |
|--------|-----|-------------|
| POST | `/api/posts/{id}/favourite` | Guarda un post como favorito |
| DELETE | `/api/favourites/{id}` | Elimina un favorito |
| GET | `/favourites` | Vista con todos los favoritos |

### Capturas de la aplicación

![](capturas/app1.png)

![](capturas/app2.png)

## Conceptos clave

**HTTP y JSON**
HTTP es el protocolo de comunicación entre cliente y servidor. Cada petición usa un método que indica la intención: GET para leer, POST para crear, PUT para modificar y DELETE para eliminar. JSON (JavaScript Object Notation) es el formato estándar para intercambiar datos entre sistemas, legible tanto por humanos como por máquinas.

**cURL**
Biblioteca de PHP que permite realizar peticiones HTTP desde el servidor. Se configura mediante opciones (`CURLOPT_*`) y permite controlar método, cabeceras, body y verificación SSL.

**Laravel Http::**
Facade de Laravel que simplifica el consumo de APIs externas. Ofrece métodos como `Http::get()`, `Http::post()`, `Http::put()` y `Http::delete()` con una sintaxis mucho más limpia que cURL.

**SSL/HTTPS**
La "S" de HTTPS implica una capa de cifrado TLS que requiere certificados de confianza. cURL verifica por defecto que el servidor tenga un certificado válido usando el archivo `cacert.pem`.
