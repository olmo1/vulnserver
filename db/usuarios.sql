-- Un usuario por aplicación con permisos mínimos.
-- Las contraseñas NO se escriben aquí: se crean en el servidor con
--   CREATE USER '...'@'localhost' IDENTIFIED BY '...';
-- y se guardan en .env / config.php (fuera del repo).

-- Aplicación web (IAW)
-- GRANT SELECT, INSERT, UPDATE ON vulnserver.* TO 'web_app'@'localhost';

-- Copias de seguridad
-- GRANT SELECT, SHOW VIEW, TRIGGER, LOCK TABLES, EVENT ON vulnserver.* TO 'backup'@'localhost';
