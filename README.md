# VulnServer · Grupo 6 · Server 2

Proyecto intermodular (Nebrija FP): servidor *on-premise* de monitorización de vulnerabilidades. ASIR monta y asegura el servidor (Linux, Nginx, DNS, MySQL/MariaDB, UFW, Fail2ban, TLS, backups), DAM desarrolla la API **VulnFollowUp** e IAW la aplicación web PHP.

## Estructura

```
api/      DAM · VulnFollowUp (Docker: API en 127.0.0.1:8080, BD sin puertos publicados)
web/      IAW · aplicación PHP (Nginx solo sirve web/public/)
db/       BD · esquema, usuarios por aplicación y scripts de backup/restauración
infra/    ASIR · aso/ (sistema), sri/ (Nginx, BIND), sad/ (SSH, UFW, Fail2ban, TLS), ansible/
docs/     arquitectura, api/openapi.yaml, procedimientos y memorias
```

## Quién se encarga de qué

| Carpeta | Módulo | Responsables |
|---|---|---|
| `api/`, `docs/api/` | DAM | _(por completar)_ |
| `web/` | IAW | _(por completar)_ |
| `db/` | BD | _(por completar)_ |
| `infra/` | ASIR (ASO, SRI, SAD) | Pablo Rodríguez del Olmo (@olmo1) |

Los responsables de cada carpeta están también en `.github/CODEOWNERS`.

## Cómo trabajamos

- Los cambios entran por **pull request** a `main`, con la plantilla rellena (qué cambia, cómo se ha probado y capturas). Normas completas en [`CONTRIBUTING.md`](CONTRIBUTING.md).
- Las **incidencias del despliegue** se abren como issue con la plantilla *Incidencia de despliegue*, para que quede todo registrado.
- **Ningún secreto en el repo:** contraseñas y claves van en `.env` o `config.php`, que están en `.gitignore`. Solo se suben los `.example`. En `infra/sad/tls/` solo va `ca.crt` y los `.cnf`, nunca claves privadas.
- El servidor descarga el código con una **deploy key de solo lectura**; no usa la cuenta de nadie.

## Datos del despliegue

| Dato | Valor |
|---|---|
| Dominio | `vulnserver.local` |
| API DAM (pública, vía Nginx) | `https://vulnserver.local/api/dam/` |
| API DAM (interna) | `127.0.0.1:8080` (no accesible desde la LAN) |
| Despliegue de la API | viernes 11/12/2026, 10:00 |
