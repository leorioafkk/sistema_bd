# Sistema de Biblioteca Digital

Aplicación web para consultar un catálogo de libros y administrar usuarios, categorías, roles, permisos y préstamos.

## Módulos principales

- **Catálogo:** búsqueda de libros por título, autor y categoría.
- **Usuarios y acceso:** inicio y cierre de sesión, administración de usuarios y asignación de roles. No hay registro público: el administrador crea la cuenta del lector, quien luego puede iniciar sesión y solicitar libros en línea.
- **Seguridad:** permisos configurables por rol.
- **Préstamos:** solicitudes, aprobación y registro de devoluciones.
- **Reportes:** consulta de préstamos con información del lector y del libro.

## Estructura del proyecto

```text
Sistema_bd/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── BookController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── HomeController.php
│   │   │   ├── LoanController.php
│   │   │   ├── LoanReportController.php
│   │   │   ├── RoleController.php
│   │   │   └── UserController.php
│   │   └── Middleware/
│   │       └── EnsureUserIsActive.php
│   ├── Models/
│   │   ├── Book.php
│   │   ├── Category.php
│   │   ├── Loan.php
│   │   ├── Permission.php
│   │   ├── Role.php
│   │   └── User.php
│   └── Providers/
├── bootstrap/                 # Inicio y configuración del framework
├── config/                    # Configuración de Laravel
├── database/
│   ├── factories/             # Datos de prueba
│   ├── migrations/            # Tablas y relaciones de la base de datos
│   └── seeders/               # Datos iniciales y de demostración
├── docs/
│   ├── diccionario_datos.md   # Campos y restricciones
│   ├── guion_presentacion.md  # Recorrido de demostración
│   └── modelo_datos.md        # Diagrama entidad-relación
├── public/
│   ├── css/                   # Estilos publicados
│   └── index.php              # Entrada web de Laravel
├── resources/
│   ├── css/                   # Estilos fuente
│   ├── js/                    # JavaScript fuente
│   └── views/
│       ├── admin/
│       │   ├── books/
│       │   ├── categories/
│       │   ├── roles/
│       │   └── users/
│       ├── auth/
│       ├── home/
│       ├── layouts/
│       ├── loans/
│       └── reports/
├── routes/
│   ├── console.php
│   └── web.php                # Rutas del sistema
├── storage/                   # Logs, caché y archivos generados
├── tests/
│   ├── Feature/               # Pruebas de flujos y endpoints
│   └── Unit/
├── artisan                    # Consola de comandos de Laravel
├── biblioteca.sql             # Exportación de phpMyAdmin: esquema y datos ficticios
├── composer.json              # Dependencias PHP
└── .env.example               # Plantilla de configuración local
```

`vendor/`, archivos de caché y `.env` son dependencias o datos locales; no se incluyen en el árbol principal de presentación. No mover las carpetas estándar de Laravel: cada una tiene una función dentro del framework.

## Base de datos

La aplicación utiliza una base de datos relacional MySQL/MariaDB. Las migraciones de `database/migrations/` definen las tablas, claves y relaciones; los seeders de `database/seeders/` cargan datos iniciales o de demostración.

El directorio `docs/` contiene el modelo de datos, el diccionario y el guion de presentación. El archivo `biblioteca.sql` de la raíz es una exportación completa de phpMyAdmin: incluye el esquema y datos ficticios. Para crear una base desde cero, impórtalo en una base vacía llamada `biblioteca`, o crea el esquema con `php artisan migrate`; no importes el volcado sobre una base que ya tenga esas tablas. Si necesitas datos de demostración al usar migraciones, puedes cargar los seeders. Evita volver a ejecutar `php artisan db:seed` en la base de evaluación: los seeders incluyen datos de préstamos demo.

## Ejecución local

1. Configura la conexión a MySQL/MariaDB en `.env` usando `.env.example` como referencia.
2. Crea la base de datos importando `biblioteca.sql` en una base vacía, o ejecuta `php artisan migrate` para crear las tablas.
3. Ejecuta `php artisan serve` y abre la dirección local indicada por Laravel.
4. Para ejecutar las pruebas, usa `php artisan test`.
