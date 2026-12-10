# Diccionario de datos

La estructura se basa en las migraciones de `database/migrations/`. Los tipos `string`, `text`, `date`, `timestamp` y `unsignedInteger` se describen según el esquema de Laravel; su representación concreta depende del motor SQL.

## Tablas funcionales

### `roles`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del rol. |
| `name` | string | Único | Nombre del rol, por ejemplo `admin`, `librarian` o `member`. |
| `description` | text | Nullable | Descripción de su propósito. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

### `permissions`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del permiso. |
| `name` | string | Único | Código del permiso, por ejemplo `books.manage` o `loans.approve`. |
| `description` | text | Nullable | Acción que habilita el permiso. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

### `role_permissions`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `role_id` | bigint | PK compuesta, FK a `roles.id`, borrado en cascada | Rol al que se asigna el permiso. |
| `permission_id` | bigint | PK compuesta, FK a `permissions.id`, borrado en cascada | Permiso asignado al rol. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de asignación y actualización. |

La clave primaria está compuesta por `role_id` y `permission_id`.

### `users`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del usuario. |
| `role_id` | bigint | FK a `roles.id`, obligatorio | Rol asignado. |
| `name` | string | Obligatorio | Nombre visible del usuario. |
| `email` | string | Único | Correo usado para identificar la cuenta. |
| `email_verified_at` | timestamp | Nullable | Fecha de verificación del correo. |
| `password` | string | Obligatorio | Contraseña almacenada mediante hash por Laravel. |
| `remember_token` | string | Nullable | Token de “recordarme” de la autenticación. |
| `status` | string | Obligatorio, predeterminado `active` | Estado de acceso; la aplicación admite `active` e `inactive`. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

### `categories`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador de la categoría. |
| `name` | string | Único | Nombre de la categoría. |
| `description` | text | Nullable | Descripción de los libros que agrupa. |
| `status` | string | Obligatorio, predeterminado `active` | Estado de la categoría. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

### `books`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del libro. |
| `category_id` | bigint | FK a `categories.id`, obligatorio | Categoría del libro. |
| `title` | string | Obligatorio | Título. |
| `author` | string | Obligatorio | Autor o autores. |
| `isbn` | string | Nullable, único cuando se informa | ISBN del libro. |
| `stock` | unsigned integer | Obligatorio, predeterminado `0` | Ejemplares disponibles para préstamos. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

### `loans`

| Campo | Tipo | Restricciones | Descripción |
|---|---|---|---|
| `id` | bigint | PK, autoincremental | Identificador del préstamo. |
| `user_id` | bigint | FK a `users.id`, obligatorio | Usuario que solicita el libro. |
| `book_id` | bigint | FK a `books.id`, obligatorio | Libro solicitado. |
| `pickup_location` | string | Obligatorio | Lugar seleccionado para retirar el libro. |
| `loan_date` | date | Obligatorio | Fecha de inicio o aprobación del préstamo. |
| `due_date` | date | Obligatorio | Fecha límite de devolución. |
| `return_date` | date | Nullable | Fecha en que se registra la devolución. |
| `status` | string | Obligatorio | Estado manejado por la aplicación: `pending`, `active` o `returned`. |
| `created_at`, `updated_at` | timestamp | Nullable | Fechas de creación y última modificación. |

## Tablas de soporte

Laravel también utiliza `password_reset_tokens` (recuperación de contraseña), `sessions` (sesiones web), `cache` y `cache_locks` (caché y bloqueos), `jobs` y `job_batches` (colas) y `failed_jobs` (trabajos fallidos). Sus definiciones completas están en las migraciones iniciales del framework.

## Observaciones

- Las migraciones no agregan restricciones `CHECK` para los valores de `status`; la validación de los estados permitidos se realiza en la aplicación.
- Las claves foráneas a usuarios, libros y categorías conservan el comportamiento restrictivo predeterminado del motor. La relación `role_permissions` sí elimina sus asignaciones en cascada al borrar un rol o permiso.
- `role_id` se agregó a `users` en una migración posterior a la creación de la tabla `users`; en el esquema final es obligatorio.
