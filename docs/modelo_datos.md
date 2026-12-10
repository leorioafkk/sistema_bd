# Modelo de datos            

El diagrama representa las relaciones definidas por las migraciones de Laravel. Las tablas cachw , `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` y `sessions` son tablas de soporte del framework y no forman parte del modelo funcional de biblioteca. 

`

    ROLES {
         id PK
         name UK
         description
         created_at_updated_at
    }

    PERMISSIONS {
         id PK
         name UK
         description
         created_at_updated_at
    }

    ROLE_PERMISSIONS {                                              relacion
         role_id PK, FK
         permission_id PK, FK
         created_at_updated_at
    }

    USERS {
         id PK
         role_id FK
         name
         email 
         password
         status
         created_at_updated_at
    }

    CATEGORIES {
         id PK
         name UK
         description
         status
         created_at_updated_at
    }

    BOOKS {
         id PK
         category_id FK
         title
         author
         isbn UK
         stock
         created_at_updated_at
    }

    LOANS {
         id PK
         user_id FK
         book_id FK
         pickup_location
         loan_date
         due_date
         return_date
         status
         created_at_updated_at
    }
```

---- Relaciones y reglas -----

- Un rol puede estar asignado a muchos usuarios; cada usuario tiene un rol .
- Roles y permisos tienen una relación muchos a muchos, resuelta por roles_permisos. La clave primaria compuesta evita repetir la misma asignación.
- Una categoría puede clasificar muchos libros; cada libro tiene una categoría mediante books.category_id.
- Un usuario puede registrar varios préstamos y un libro puede aparecer en varios préstamos. Cada préstamo pertenece a un usuario y a un libro.
- Las claves foráneas de `users`, `books` y `loans` no afectan ; la aplicación evita borrar usuarios con préstamos y la base de datos impide dejar referencias inválidas.
- `status` es una columna de texto para saber como se encuentra cada cosa. La aplicación maneja estados de usuario activo e inactivo, estados de categoría activo/incativo y estados de préstamo pendiente, activo y devuelto.
----------------------------------------------                                                                Sí, es mejor explicarlo así: el administrador crea la cuenta y asigna el rol de lector; luego el lector -inicia sesión y solicita libros en línea, y el bibliotecario aprueba las solicitudes. No hay registro público.

