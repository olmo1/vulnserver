# Normas de trabajo

## Ramas

- `main`: solo código revisado y que funciona. No se hace push directo.
- `asir/<tema>`: trabajo de ASIR (por ejemplo, `asir/nginx-tls`).
- `dam/<tema>`: trabajo de DAM (por ejemplo, `dam/endpoint-vulnerabilidades`).
- `docs/<tema>`: cambios de documentación o del contrato de la API.

## Commits

Formato corto: `tipo(ámbito): descripción`

```
feat(api): añade GET /api/v1/vulnerabilidades
fix(nginx): corrige el proxy_pass hacia la API
docs(contrato): fija el puerto de la API
```

Tipos: `feat`, `fix`, `docs`, `config`, `test`, `chore`.

## Pull requests

1. Cada PR enlaza su issue (`Closes #12`).
2. Si toca el contrato, Nginx/UFW hacia la API o el formato de las respuestas, la revisa al menos una persona **del otro equipo**.
3. Se rellena la plantilla del PR, incluida la sección «Cómo probarlo».

## Issues

- **Petición de integración**: cuando un equipo necesita algo del otro.
- **Bug**: algo que no funciona.
- Se cierran solo cuando quien lo pidió confirma que funciona.

## Seguridad

- Nunca se suben contraseñas, API keys ni certificados privados (`.key`, `.pem`).
- Si se sube un secreto por error: se avisa en el grupo, **se cambia la clave** y luego se limpia el historial. Borrar el archivo no basta.
