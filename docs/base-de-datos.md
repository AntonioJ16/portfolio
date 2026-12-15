# Base de datos

MariaDB 11.8 en Docker Compose (servicio `db`). Los tests usan SQLite en memoria, igual que el CI.

## Tablas propias

| Tabla | Contenido | Filas tras el seed |
| --- | --- | --- |
| `skill_categories` | Grupos de habilidades (backend, frontend...) con icono, color y orden | 6 |
| `skills` | Habilidades de cada grupo, en orden | 23 |
| `projects` | Proyectos; `technologies` y `steps` son listas JSON | 1 |
| `contact_messages` | Mensajes del formulario de contacto (datos personales); `reason` es el motivo (`App\Enums\ContactReason`) y `consented_at` la aceptación de la privacidad | 1 (de ejemplo, ficticio) |

La portada lee las habilidades y los proyectos de la base de datos (`HomeController`). Sus datos se
editan en `database/seeders/SkillSeeder.php` y `ProjectSeeder.php` y se aplican con `php artisan db:seed`.
`config/portfolio.php` solo guarda los datos personales (nombre, textos, enlaces y email).

Los seeders son idempotentes: ejecutar `db:seed` varias veces no duplica filas.

## Tablas de Laravel

- Necesarias con la configuración actual: `migrations`, `sessions` (`SESSION_DRIVER=database`),
  `cache` y `cache_locks` (`CACHE_STORE=database`), `jobs`, `job_batches` y `failed_jobs` (`QUEUE_CONNECTION=database`).
  `sessions` y `cache` cambian de tamaño al navegar, así que no sirven para comprobar restauraciones.
- Sin uso por ahora: `users` y `password_reset_tokens`. La web no tiene inicio de sesión. Se mantienen
  vacías y el seeder ya no crea el usuario de prueba.

## Comandos (terminal Ubuntu-24.04, en ~/projects/portfolio)

```sh
# Arrancar MariaDB y esperar a que esté sana
docker compose up -d --wait db

# Crear las tablas y cargar los datos
php artisan migrate --seed

# Empezar de cero (BORRA todas las tablas): solo en desarrollo
php artisan migrate:fresh --seed

# Recuento de filas de todas las tablas (vale para MariaDB y SQLite)
php artisan portfolio:filas

# Mensajes del formulario de contacto: filtrar por motivo o sin leer, y ver uno entero (lo marca como leído)
php artisan portfolio:mensajes --motivo=empleo --sin-leer
php artisan portfolio:mensajes --ver=1

# Recuento con SQL dentro del contenedor; las credenciales se leen de las MARIADB_* del propio contenedor
docker compose exec db sh -c 'mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE" --table -e "
SELECT \"skill_categories\" AS tabla, COUNT(*) AS filas FROM skill_categories
UNION ALL SELECT \"skills\", COUNT(*) FROM skills
UNION ALL SELECT \"projects\", COUNT(*) FROM projects
UNION ALL SELECT \"contact_messages\", COUNT(*) FROM contact_messages
UNION ALL SELECT \"users\", COUNT(*) FROM users;"'

# Parar MariaDB (los datos siguen en el volumen portfolio_mariadb_data)
docker compose stop db
```

Valores esperados tras `migrate:fresh --seed`: skill_categories 6, skills 23, projects 1,
contact_messages 1, users 0, migrations 7.
