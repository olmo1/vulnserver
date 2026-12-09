# api · DAM · VulnFollowUp

Carpeta de DAM. Todo lo que necesita ASIR para desplegar la API va aquí, entregado por **pull request**.

## Qué tiene que haber

| Ruta | Contenido |
|---|---|
| `api/src/` | Código de la API |
| `api/Dockerfile` | Imagen de la API (usuario **no root** dentro del contenedor) |
| `api/docker-compose.yml` | API + su base de datos |
| `api/.env.example` | Nombres de las variables, **sin valores** |
| `api/db/` | Esquema y datos de prueba de vuestra BD |
| `docs/api/openapi.yaml` | Endpoints, autenticación y `GET /health` |

## Reglas del `docker-compose.yml`

- API publicada **solo en local**: `ports: ["127.0.0.1:8080:8080"]`. Con `"8080:8080"` Docker abre el puerto a toda la red y se salta UFW.
- La BD **sin `ports:`**: la API llega a ella por la red interna de Compose (`DB_HOST=db`).
- Variables con `env_file: .env`. Nada de contraseñas escritas en el compose.
- Límites de memoria y CPU (`mem_limit`, `cpus`) y `restart: unless-stopped`.

Nginx publica la API en `https://vulnserver.local/api/dam/` y la reenvía a `127.0.0.1:8080` **quitando el prefijo**: una petición a `/api/dam/health` llega a la API como `/health`.

## Probar en local

Antes de abrir el pull request, comprobad que todo arranca en limpio. Desde la raíz del repositorio:

```bash
cp api/.env.example api/.env     # copia de la plantilla
nano api/.env                     # o cualquier editor: valores de PRUEBA, nunca los del servidor
cd api && docker compose up -d    # arrancar la API y su BD
docker compose ps                 # los contenedores deben estar running/healthy
curl -s http://127.0.0.1:8080/health
```

`api/.env` **no se sube**: está en `.gitignore`. Si `git status` lo muestra como archivo nuevo, algo va mal; no lo añadáis.

- Si vuestra BD **no es MySQL/MariaDB**, podéis cambiar los nombres de las variables de `api/.env.example` a los que use vuestro motor, siempre **sin valores**.
- El servicio de la BD en el `docker-compose.yml` debe llamarse **`db`**. Si le dais otro nombre, cambiad `DB_HOST` para que coincida.

## Cómo entregarlo

```bash
git clone https://github.com/olmo1/vulnserver.git
cd vulnserver
git switch -c dam/demo-viernes          # rama propia, nunca directamente en main
# ... copiar vuestro código en api/ y la documentación en docs/api/ ...
git add api docs/api
git commit -m "dam: API VulnFollowUp para la demo"
git push -u origin dam/demo-viernes
```

Después, en GitHub: **Compare & pull request** → rellenar la plantilla → ASIR lo revisa y lo integra en `main`. La versión de la demo se marca con la etiqueta `v0.2-demo-dam`, y es la que se despliega.

## Datos (completar)

| Dato | Valor |
|---|---|
| Lenguaje / framework | |
| Motor y versión de la BD | |
| Autenticación | |
| Puerto interno | 8080 |
