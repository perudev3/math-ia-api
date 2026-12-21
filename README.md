# Math IA API

Backend Laravel 12 para Game Mate Matemáticos. La API administra identidad, progreso, ejercicios, puntuación, vidas e historial del tutor Gemini.

## Requisitos
- PHP 8.2+ con extensiones PDO MySQL, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON y Fileinfo.
- Composer 2.
- MySQL 8+ o MariaDB compatible.

## Instalación local
1. `git clone https://github.com/perudev3/math-ia-api.git`
2. `composer install`
3. `cp .env.example .env`
4. Configurar DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL, FRONTEND_URL y GEMINI_API_KEY.
5. `php artisan key:generate`
6. `php artisan migrate`
7. `php artisan serve`

API local: `http://127.0.0.1:8000/api/v1`.

## Variables importantes
- `GEMINI_API_KEY`: clave privada de Google AI Studio, solo en servidor.
- `GEMINI_MODEL`: modelo Gemini configurado para la tutoría.
- `FRONTEND_URL`: origen exacto del frontend; varios orígenes separados por coma.
- `DB_*`: conexión MySQL.

## Despliegue StackCP
La raíz pública del dominio/subdominio debe apuntar a la carpeta `public/` de este proyecto. Nunca apuntar el dominio a la raíz del repositorio ni exponer `.env`, `vendor`, `app` o `storage`.
Ejecutar `composer install --no-dev --optimize-autoloader` y `php artisan migrate --force` tras configurar variables de entorno. Generar `APP_KEY` una sola vez y conservarla.

## Endpoints
Ver `docs/api-contract.md`. Rutas protegidas con Laravel Sanctum bearer token.

## Estado
La base de API y el contrato están implementados en rama de desarrollo. Antes de producción se deben ejecutar pruebas automatizadas y validar Gemini, CORS, migraciones y hosting real.
