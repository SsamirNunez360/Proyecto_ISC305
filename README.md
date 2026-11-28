# Sitio Web - Ingeniería en Sistemas Computacionales (UNAH Campus Choluteca)

Proyecto final para la asignatura de **Programación Web (ISC-305)**, UNAH Campus Choluteca.

Plataforma web informativa y de gestión académica para la carrera de Ingeniería en Sistemas Computacionales, compuesta por un backend como API RESTful en Laravel y un frontend desacoplado en Angular con Server-Side Rendering (SSR) y Signals.

## Estructura del Repositorio

- `backend/`: API RESTful desarrollada con Laravel y MySQL.
- `frontend/`: Aplicación SPA con SSR desarrollada en Angular.

## Requisitos Previos

- PHP >= 8.3
- Composer >= 2.0
- MySQL >= 8.0
- Node.js >= 20
- npm >= 10
- Angular CLI >= 19

## Instalación y Configuración

### Backend (Laravel)

1. Ingresar al directorio del backend:
   ```bash
   cd backend
   ```
2. Instalar dependencias de PHP:
   ```bash
   composer install
   ```
3. Configurar variables de entorno:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configurar la base de datos en `.env` y ejecutar migraciones con seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Iniciar servidor de desarrollo:
   ```bash
   php artisan serve
   ```

### Frontend (Angular)

1. Ingresar al directorio del frontend:
   ```bash
   cd frontend
   ```
2. Instalar dependencias de Node:
   ```bash
   npm install
   ```
3. Iniciar servidor de desarrollo con SSR:
   ```bash
   npm run start
   ```

---
*Nota: Este es un proyecto con fines puramente académicos y no representa el sitio oficial institucional de la UNAH.*
