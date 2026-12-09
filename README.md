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
| `web/` | IAW · Grupo 6 | Pablo Rodríguez del Olmo (@olmo1), Adrián Krasimirov Mirchev (@GHOSTSAMURAIX), Rodrigo Martín López (@usuario-rodrigo) |
| `db/` | BD · Grupo 6 | Pablo Rodríguez del Olmo (@olmo1), Adrián Krasimirov Mirchev (@GHOSTSAMURAIX), Rodrigo Martín López (@usuario-rodrigo) |
| `infra/` | ASIR (ASO, SRI, SAD) · Grupo 6 | Pablo Rodríguez del Olmo (@olmo1), Adrián Krasimirov Mirchev (@GHOSTSAMURAIX), Rodrigo Martín López (@usuario-rodrigo) |

Los responsables de cada carpeta están también en `.github/CODEOWNERS`.

## Cómo trabajamos

- Los cambios entran por **pull request** a `main`, con la plantilla rellena (qué cambia, cómo se ha probado y capturas). Normas completas en [`CONTRIBUTING.md`](CONTRIBUTING.md).
- Las **incidencias del despliegue** se abren como issue con la plantilla *Incidencia de despliegue*, para que quede todo registrado.
- **Ningún secreto en el repo:** contraseñas y claves van en `.env` o `config.php`, que están en `.gitignore`. Solo se suben los `.example`. En `infra/sad/tls/` solo va `ca.crt` y los `.cnf`, nunca claves privadas.
- El servidor descarga el código por HTTPS (`git clone https://github.com/olmo1/vulnserver.git /srv/vulnserver`). Al ser público no necesita credenciales; por eso **nunca** se sube un secreto.
- **GitHub es el único canal de comunicación entre ASIR y DAM:** el código entra por pull request y todo lo demás (peticiones, altas, incidencias) por issues.
- **Un pull request solo se integra si las 4 comprobaciones automáticas están en verde** (sin secretos, Docker Compose de la API, OpenAPI válido y shellcheck de los scripts). Si falla una, el error dice qué hay que corregir.

## DAM: cómo pasar vuestro trabajo

1. Aceptad la invitación de colaborador (llega al correo de vuestra cuenta de GitHub).
2. Trabajad en una rama `dam/...` y dejad el código en `api/` y la documentación en `docs/api/`. Detalles en [`api/README.md`](api/README.md).
3. Abrid un **pull request** a `main`. ASIR lo revisa y lo integra.
4. Para tener acceso al servidor de pruebas, abrid una issue **Alta de un miembro de DAM** (una por persona).
5. Si algo falla en el despliegue, issue **Incidencia de despliegue**. Para pedirnos algo, **Solicitud a DAM** / mención con `@`.
6. Activad **Watch → All Activity** en el repositorio para que os lleguen los avisos.

Los secretos (contraseñas, API key) **no pasan por GitHub**: ASIR los genera en el servidor y, si DAM necesita alguno para probar, se lo deja en su carpeta SFTP.

## Datos del despliegue

| Dato | Valor |
|---|---|
| Dominio | `vulnserver.local` |
| API DAM (pública, vía Nginx) | `https://vulnserver.local/api/dam/` |
| API DAM (interna) | `127.0.0.1:8080` (no accesible desde la LAN) |
| Despliegue de la API | viernes 11/12/2026, 10:00 (etiqueta `v0.2-demo-dam`) |
| Acceso de DAM al servidor | Tailscale (22, 80, 443) + SFTP con `dam-deploy` |
| Procedimiento de despliegue | [`docs/procedimientos/despliegue-api-dam.md`](docs/procedimientos/despliegue-api-dam.md) |
