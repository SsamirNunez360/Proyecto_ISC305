# Documentación de la API RESTful - Proyecto ISC-305

API RESTful pura desarrollada con Laravel 11/13 y MySQL para el sitio web de la carrera de Ingeniería en Sistemas Computacionales de la UNAH (Campus Choluteca).

## Información General

- **URL Base Local**: `http://127.0.0.1:8000/api`
- **Formato de datos**: `application/json` (todas las solicitudes y respuestas manejan JSON puro).
- **Autenticación**: Laravel Sanctum mediante encabezado HTTP:
  ```http
  Authorization: Bearer <access_token>
  ```
- **Control de Acceso basado en Roles (RBAC)**:
  - `admin`: Acceso completo a todas las rutas, gestión de usuarios, auditoría, papelera y restauración.
  - `editor`: Gestión de contenidos (crear, actualizar, borrado lógico de noticias, docentes, asignaturas y eventos). Sin acceso a papelera, restauración ni gestión de usuarios.
  - *Público*: Consulta de listados y detalles sin autenticación.

---

## Códigos de Respuesta HTTP

| Código | Significado | Descripción |
|---|---|---|
| `200 OK` | Éxito | Operación de consulta, actualización o eliminación lógica completada con éxito. |
| `201 Created` | Creado | Registro creado exitosamente en la base de datos. |
| `401 Unauthorized` | No autenticado | Token ausente, revocado o inválido; o credenciales de acceso incorrectas. |
| `403 Forbidden` | Acceso denegado | Usuario autenticado pero sin el rol requerido (`RolMiddleware`). |
| `404 Not Found` | No encontrado | El recurso o registro solicitado no existe o está eliminado lógicamente. |
| `422 Unprocessable Entity` | Error de validación | Los datos enviados en el cuerpo de la solicitud no superaron las reglas del servidor. |

---

## Resumen de Endpoints

### 1. Autenticación

#### `POST /login`
Inicia sesión y genera un token Bearer.
- **Público**
- **Body**:
  ```json
  {
    "email": "admin@unah.edu.hn",
    "password": "Admin123*"
  }
  ```
- **Respuestas**:
  - `200 OK`: Devuelve `access_token`, `token_type` y datos del usuario con su rol.
  - `401 Unauthorized`: Credenciales incorrectas.
  - `422 Unprocessable Entity`: Error de formato de correo o campos obligatorios.

#### `GET /me` (o `/user`)
Obtiene la información del usuario autenticado.
- **Header**: `Authorization: Bearer <token>`
- **Respuestas**: `200 OK`, `401 Unauthorized`.

#### `POST /logout`
Revoca el token de acceso actual.
- **Header**: `Authorization: Bearer <token>`
- **Respuestas**: `200 OK`, `401 Unauthorized`.

---

### 2. Asignaturas

| Método | Endpoint | Acceso | Descripción |
|---|---|---|---|
| `GET` | `/asignaturas` | Público | Lista asignaturas (filtros: `periodo`, `search`). |
| `GET` | `/asignaturas/{id}` | Público | Detalle de una asignatura. |
| `POST` | `/asignaturas` | Admin, Editor | Crea una asignatura (`codigo` único). |
| `PUT` | `/asignaturas/{id}` | Admin, Editor | Actualiza una asignatura (ignora su propio ID en regla unique). |
| `DELETE` | `/asignaturas/{id}` | Admin, Editor | Borrado lógico (`SoftDeletes`). |

---

### 3. Docentes

| Método | Endpoint | Acceso | Descripción |
|---|---|---|---|
| `GET` | `/docentes` | Público | Lista docentes (filtro: `search`). |
| `GET` | `/docentes/{id}` | Público | Detalle de un docente. |
| `POST` | `/docentes` | Admin, Editor | Registra un docente (`correo` único). |
| `PUT` | `/docentes/{id}` | Admin, Editor | Actualiza datos del docente (ignora ID actual). |
| `DELETE` | `/docentes/{id}` | Admin, Editor | Borrado lógico (`SoftDeletes`). |

---

### 4. Noticias

| Método | Endpoint | Acceso | Descripción |
|---|---|---|---|
| `GET` | `/noticias` | Público | Lista noticias (filtros: `categoria`, `destacada`). |
| `GET` | `/noticias/{id}` | Público | Detalle de una noticia con autor. |
| `POST` | `/noticias` | Admin, Editor | Publica una noticia asignada al usuario autenticado. |
| `PUT` | `/noticias/{id}` | Admin, Editor | Actualiza una noticia. |
| `DELETE` | `/noticias/{id}` | Admin, Editor | Borrado lógico (`SoftDeletes`). |

---

### 5. Eventos

| Método | Endpoint | Acceso | Descripción |
|---|---|---|---|
| `GET` | `/eventos` | Público | Lista eventos ordenados por fecha y hora (filtro: `categoria`). |
| `GET` | `/eventos/{id}` | Público | Detalle de un evento. |
| `POST` | `/eventos` | Admin, Editor | Crea un evento académico o estudiantil. |
| `PUT` | `/eventos/{id}` | Admin, Editor | Actualiza datos del evento. |
| `DELETE` | `/eventos/{id}` | Admin, Editor | Borrado lógico (`SoftDeletes`). |

---

### 6. Papelera y Restauración

Exclusivo para usuarios con rol `admin`.
- `GET /papelera/{modulo}`: Consulta registros con borrado lógico (`modulo`: `noticias`, `docentes`, `asignaturas`, `eventos`).
- `POST /papelera/{modulo}/{id}/restaurar`: Restaura el registro y lo vuelve visible en endpoints públicos.
- **Respuestas**: `200 OK`, `403 Forbidden` (si es editor), `404 Not Found` (si no está en papelera).

---

### 7. Bitácora de Auditoría

Exclusivo para usuarios con rol `admin`.
- `GET /bitacoras`: Consulta la bitácora de auditoría con datos de usuario, acción, módulo, registro ID, IP, user-agent y fecha/hora.
- **Filtros**: `modulo`, `accion`, `per_page`.
- **Respuestas**: `200 OK`, `403 Forbidden` (si es editor), `401 Unauthorized`.

---

### 8. Usuarios y Roles

Exclusivo para usuarios con rol `admin`.
- `GET /usuarios`: Lista usuarios registrados y sus roles asociados.
- `GET /roles`: Lista catálogo de roles del sistema.
- **Respuestas**: `200 OK`, `403 Forbidden`, `401 Unauthorized`.

---

## Importación en Postman

El archivo de colección lista para importar se encuentra en:
`docs/postman/Proyecto_ISC305_API.postman_collection.json`
