# Portfolio

[![CI](https://github.com/AntonioJ16/portfolio/actions/workflows/ci.yml/badge.svg)](https://github.com/AntonioJ16/portfolio/actions/workflows/ci.yml)

Web personal de Antonio José Díaz Peña, construida con Laravel 13, Tailwind CSS v4 y MariaDB.

## Qué incluye

- **Contenido en base de datos:** las habilidades y los proyectos de la portada se cargan con seeders que se pueden repetir sin duplicar filas.
- **Formulario de contacto:** validación, aceptación de la privacidad, honeypot contra bots y un máximo de 3 envíos por IP cada 10 minutos.
- **Gestión por consola:** comandos de Artisan para leer y filtrar los mensajes y contar las filas de cada tabla.
- **Modo claro y oscuro.**

## Integración continua

En cada push y pull request, GitHub Actions:

1. Revisa el estilo con Pint y ejecuta los tests con PHPUnit.
2. Compila el frontend con Vite.
3. Audita las dependencias de Composer y npm.
4. Construye la imagen Docker, la arranca y comprueba que responde y que no se ejecuta como root.

## Puesta en marcha

Necesitas PHP 8.4, Composer, Node.js y Docker.

```sh
git clone https://github.com/AntonioJ16/portfolio.git
cd portfolio
cp .env.example .env        # cambia las contraseñas de ejemplo
docker compose up -d --wait db
composer run setup
php artisan db:seed
composer run dev
```

Tests (usan SQLite en memoria):

```sh
composer run test
```

## Documentación

- [Base de datos y comandos](docs/base-de-datos.md)
