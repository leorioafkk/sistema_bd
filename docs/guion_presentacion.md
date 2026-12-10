# Guion de presentación y demostración
datos sistemabd

Administrador: admin@biblioteca.test
Bibliotecario: bibliotecario@biblioteca.test
Contraseña temporal para ambas: BibliotecaDemo2026!
ingresar datos 

## Antes de exponer

1. Inicia Apache y MariaDB en XAMPP y comprueba que la aplicación apunta a la base `biblioteca`.
2. Prepara una base de demostración nueva y carga las migraciones y seeders una sola vez. No vuelvas a ejecutar `php artisan db:seed` sobre la base de la evaluación: `RequestedLoansSeeder` modifica registros demo y vuelve a crear solicitudes de préstamo.
3. Ten disponibles estas cuentas demo, creadas por `DemoDataSeeder`:

   | Perfil | Correo | Contraseña |
   |---|---|---|
   | Administrador | `admin@biblioteca.test` | `BibliotecaDemo2026!` |
   | Bibliotecario | `bibliotecario@biblioteca.test` | `BibliotecaDemo2026!` |
   | Lector | `lector@biblioteca.test` | `BibliotecaDemo2026!` |
   |Cualquier lector agregado por el administrador |Contraseña personal o propia agregada ( cuenta personal de lector)| 

   Son credenciales locales de demostración definidas en el seeder; no reutilizarlas en producción.
4. Abre la aplicación y verifica que el catálogo y las cuentas demo estén cargados antes de comenzar.

## Alta de lectores

El sitio no tiene registro público. Quien quiera incorporarse como lector debe solicitarlo al administrador; este crea su cuenta, le asigna el rol de lector y le entrega sus credenciales. Después, el lector puede iniciar sesión y solicitar libros en línea. El bibliotecario revisa y aprueba esas solicitudes.
Con opcion de retiro dentro de la biblioteca la cual es de una sola sucursal opcion de mesón o entrega rapida.
Locked.

## Recorrido sugerido

1. **Inicio de sesión:** ingresar como administrador y mostrar la página principal.
2. **Usuarios:** explicar que las cuentas de lectores las crea el administrador; abrir la administración, buscar un usuario y mostrar cómo se asigna un rol y se cambia su estado. Explicar que una cuenta inactiva pierde su sesión al acceder a una ruta protegida.
3. **Roles y permisos:** mostrar los permisos configurables y el rol `admin`. Intentar editarlo no debe permitir cambios; la interfaz lo identifica como fijo.
4. **Catálogo:** crear o editar una categoría y un libro; después comprobar que aparecen en la búsqueda del catálogo.
5. **Préstamos:** como lector, solicitar un libro disponible. Cambiar al bibliotecario para aprobar la solicitud y registrar su devolución.
6. **Reporte:** abrir el reporte de préstamos, mostrar datos del lector y del libro y aplicar un filtro por estado.
7. **Cierre de sesión:** cerrar la sesión y comprobar el retorno a la pantalla de acceso.

## Qué mencionar al evaluar

- El reporte combina información de las tablas de préstamos, usuarios y libros.
- Las migraciones son la fuente de verdad del esquema; `docs/biblioteca.sql` contiene una alternativa de creación del esquema para MariaDB/MySQL.
- Las pruebas automatizadas se ejecutan con `php artisan test`. Usan SQLite en memoria y no modifican la base local de XAMPP.
