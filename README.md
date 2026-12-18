# TechSupport ADSO

Sistema académico de gestión de órdenes de soporte tecnológico desarrollado con Laravel 12, PHP 8.2+, Blade, Eloquent y MySQL/MariaDB.

## Requisitos
- PHP 8.2 o superior y extensiones habituales de Laravel (`ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `session`, `tokenizer`, `xml`).
- Composer 2.
- MySQL/MariaDB (XAMPP es válido).
- Node.js y npm.
- Git.

## Instalación en Windows con XAMPP
1. Inicia Apache y MySQL desde el panel de XAMPP.
2. En phpMyAdmin crea una base de datos llamada `tech_support_adso` con cotejamiento `utf8mb4_unicode_ci`.
3. Abre PowerShell en la carpeta del proyecto.
4. Ejecuta:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

5. Abre `http://127.0.0.1:8000`.

Si el comando `php` no se reconoce, agrega `C:\xampp\php` al PATH y abre una terminal nueva. Comprueba el PHP activo con `where.exe php` y `php --ini`.

## Cuentas de laboratorio
El seeder crea estas cuentas ficticias (cambiar contraseñas antes de cualquier despliegue):
- Admin: `admin@techsupport.test` / `AdminLab2026!`
- Instructor: `instructor@techsupport.test` / `Instructor2026!`
- Aprendiz: `aprendiz@techsupport.test` / `Aprendiz2026!`

El registro público siempre asigna el rol `aprendiz`. No se permite asignar el rol desde el formulario público.

## Comandos de diagnóstico
```bash
php -v
php --ini
php -m
composer --version
git --version
node -v
npm -v
php artisan --version
php artisan migrate:status
php artisan route:list
php artisan test
```

## Arquitectura
- Modelo: `app/Models/OrdenSoporte.php`
- Controlador Resource: `app/Http/Controllers/OrdenSoporteController.php`
- Form Request: `app/Http/Requests/StoreUpdateOrdenSoporteRequest.php`
- Policy: `app/Policies/OrdenSoportePolicy.php`
- Gate: `manage-users`, definido en `AppServiceProvider`
- Controlador RBAC: `app/Http/Controllers/Admin/UserController.php`
- Vistas: `resources/views/ordenes`, `resources/views/admin/users`.

## Permisos
| Acción | Admin | Instructor | Aprendiz |
|---|---|---|---|
| Listar/ver órdenes | Sí | Sí | Sí |
| Crear/editar | Sí | Sí | No |
| Eliminar órdenes | Sí | No | No |
| Administrar usuarios/asignar roles | Sí | No | No |
| Cambiar contraseña propia | Sí | Sí | Sí |

La autorización se comprueba en servidor mediante Policies y Gate; ocultar enlaces en Blade no reemplaza esa comprobación.

## Datos de ejemplo
`OrdenSoporteSeeder` genera 50 órdenes con Factory. `InitialAdminSeeder` usa `firstOrCreate`, por lo que puede repetirse sin duplicar las cuentas de laboratorio.

## Alcance y limitaciones
Este paquete contiene el código fuente y configuración del proyecto. `vendor/`, `node_modules/`, `.env`, credenciales reales y artefactos compilados se excluyen intencionalmente. Composer genera `composer.lock` durante `composer install`; se debe incluir ese archivo generado en la entrega final después de instalar dependencias. La autenticación incluida es una implementación Laravel/Blade compacta para el ejercicio; para una instalación Breeze completa y sus pantallas auxiliares se recomienda ejecutar `php artisan breeze:install blade` en un proyecto Laravel 12 recién instalado y revisar/mergear las rutas y vistas generadas. Las pruebas reales deben ejecutarse en el entorno del aprendiz; este paquete no declara como aprobados casos que no se hayan ejecutado.

## Git
Se recomienda trabajar con ramas `feature/*`, integrar en `develop` y luego en `main`. Registrar commits pequeños y significativos por módulo; no fabricar historial ni fechas de commits.
