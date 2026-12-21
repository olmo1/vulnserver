# Forma de trabajar

## Regla en `main`

Solo se cambia por **pull request**, con aprobación obligatoria del dueño de la carpeta (ver `.github/CODEOWNERS`). Cualquiera puede proponer cambios en cualquier carpeta, pero solo entran si los aprueba su dueño.

## Ramas

`bloque/descripción`, por ejemplo `sri/vhost-https`, `dam/endpoint-health` o `bd/script-backup`.

## Commits

Cortos y en presente: `sri: añade redirección 301 a HTTPS`.

## Etiquetas en cada hito

Por ejemplo `v0.1-seguimiento-09-12` o `v0.2-demo-dam`. En la defensa se puede enseñar cómo estaba el proyecto en cada entrega.

## Regla de oro en `infra/`

Las rutas copian las del servidor: `infra/sri/nginx/sites-available/vulnserver` va a `/etc/nginx/sites-available/vulnserver`. Así cualquiera sabe dónde va cada archivo y Ansible solo tiene que copiarlos.

## Lo que nunca entra en el repositorio

`.env`, `*.key`, `*.pem`, `ca.srl`, contraseñas y volcados con datos reales. Las contraseñas de Ansible van cifradas con `ansible-vault`.

Si se sube un secreto por error: se avisa, **se cambia la clave** y después se limpia el historial. Borrar el archivo no basta.

## Incidencias

Las incidencias del despliegue se abren como issue con la plantilla *Incidencia de despliegue*.

## Quién se encarga de qué

| Carpeta | Módulo | Responsables |
|---|---|---|
| `api/`, `docs/api/` | DAM | _(por completar)_ |
| `web/` | IAW · Grupo 6 | Pablo Rodríguez del Olmo (@olmo1), Adrián Krasimirov Mirchev (@GHOSTSAMURAIX), Rodrigo Martín López |
| `db/` | Base de datos (ASGBD) | Equipo de base de datos de 2.º de ASIR |
| `infra/` | Servidor (ASO, SRI y SAD) | Equipos de ASO, SRI y SAD de 2.º de ASIR |

Quién aprueba los cambios de cada carpeta está en `.github/CODEOWNERS`.

## Cómo trabajamos

- Los cambios entran por **pull request** a `main`, con la plantilla rellena (qué cambia, cómo se ha probado y capturas).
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
