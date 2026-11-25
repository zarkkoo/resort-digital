# Resort Digital — Laravel

Implementación de navegación y control de acceso con middlewares de Laravel.

## Requisitos
- PHP compatible con tu versión de Laravel
- Composer
- Laravel 11/12 (la configuración de alias incluida usa `bootstrap/app.php`)
- SQLite o MySQL

## Instalación
1. Crea un proyecto Laravel: `composer create-project laravel/laravel resort-digital`
2. Copia el contenido de este paquete sobre la raíz del proyecto Laravel.
3. Configura la base de datos en `.env`. Para SQLite:
   - `DB_CONNECTION=sqlite`
   - crea el archivo `database/database.sqlite`
4. Ejecuta:
   ```bash
   php artisan migrate:fresh --seed
   php artisan serve
   ```
5. Abre `http://127.0.0.1:8000`.

## Usuarios de prueba
Contraseña para los tres usuarios: `password`.

| Rol | Email | Edad | Acceso |
|---|---|---:|---|
| Administrador | admin@resort.test | 35 | Panel, casino y administración |
| Cliente adulto | cliente@resort.test | 28 | Panel y casino |
| Cliente menor | menor@resort.test | 16 | Panel; casino denegado |

## Rutas
- `/` — pública
- `/login` — pública (GET) y procesamiento de login (POST)
- `/register` — pública (pantalla ficticia)
- `/panel` — autenticación
- `/casino` — autenticación + mayoría de edad
- `/admin` — autenticación + administrador
- `/logout` — cierra la sesión

## Middleware
En Laravel 11/12, los alias se registran en `bootstrap/app.php`, dentro de `withMiddleware`.
En Laravel 10 o anterior, registra los alias en `$middlewareAliases` de `app/Http/Kernel.php` en lugar de modificar `bootstrap/app.php`.

## Publicar en GitHub
Desde la raíz del proyecto:
```bash
git init
git add .
git commit -m "Implementa control de acceso del Resort Digital"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/resort-digital.git
git push -u origin main
```
Crea antes un repositorio público vacío en GitHub. No subas el archivo `.env` ni credenciales; Laravel ya debe ignorarlo mediante `.gitignore`.
