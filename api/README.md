# api · DAM · VulnFollowUp

Lo que tiene que haber en esta carpeta para el despliegue:

- `src/`: código de la API.
- `Dockerfile` y `docker-compose.yml`:
  - La API publicada **solo en local**: `"127.0.0.1:8080:8080"`. Con `"8080:8080"` Docker abre el puerto a toda la LAN y se salta las reglas de UFW.
  - La BD **sin `ports:`**; la API llega a ella por la red interna de Compose.
- `db/`: esquema y datos de prueba de la BD de la API.
- Endpoint `GET /health` para comprobar que la API está viva.
- Documentación en [`../docs/api/openapi.yaml`](../docs/api/openapi.yaml), incluida la autenticación.

Completar aquí:

| Dato | Valor |
|---|---|
| Lenguaje / framework | |
| Motor y versión de la BD | |
| Autenticación | |
| Variables de entorno | ver `../.env.example` |
