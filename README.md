# Portal de Páginas Web Favoritas

**INF560 — Desarrollo Web Backend**  
**Autor:** Clyder Remmy Moreira Quispe  
**Gestión:** 2026

## Descripción

Aplicación web desarrollada con Laravel 13, Breeze, PostgreSQL y Tailwind CSS que permite a cada usuario autenticado gestionar su propia lista de sitios web favoritos.

## Tecnologías

- Laravel 13 / PHP 8.3
- PostgreSQL
- Laravel Breeze (Blade)
- Tailwind CSS

## Instalación

```bash
git clone https://github.com/Remmy002/favoritos-app.git
cd favoritos-app
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

Configura tu `.env` con los datos de tu PostgreSQL, luego:

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

## Credenciales de prueba

| Campo    | Valor             |
|----------|-------------------|
| Email    | prueba@test.com   |
| Password | password123       |

## Funcionalidades

- Registro e inicio de sesión (Breeze en español)
- CRUD completo de sitios favoritos
- Aislamiento por usuario (cada usuario ve solo sus sitios)
- Búsqueda por título y filtro por categoría
- Indicador visual para sitios destacados ★
- Validación con Form Request y mensajes flash