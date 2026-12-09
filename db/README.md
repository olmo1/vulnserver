# db · MySQL/MariaDB de la aplicación

- `schema/`: tablas, vistas y procedimientos, en scripts numerados (`01_tablas.sql`, `02_vistas.sql`…).
- `usuarios.sql`: un usuario por aplicación con los permisos mínimos (`GRANT`). Las contraseñas no se escriben aquí.
- `scripts/`: `backup.sh`, `restore.sh` y la prueba de restauración.
