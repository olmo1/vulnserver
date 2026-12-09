# Contrato de integración ASIR ↔ DAM

> **Estado: BORRADOR.** Lo marcado como _pendiente_ lo completa DAM. Cuando los dos equipos lo aprueben (pull request revisado por ambos), el estado pasa a **ACORDADO** y cualquier cambio posterior se hace por pull request.

## 1. Despliegue

| Dato | Valor | Responsable |
|---|---|---|
| Dónde corre la API | En `vulnserver`, con Docker Compose (`api/docker-compose.yml`), detrás de Nginx | ASIR despliega, DAM entrega |
| Puerto interno | `127.0.0.1:8080` (solo localhost; no se abre en UFW) | DAM |
| Ruta pública | `https://vulnserver.local/api/dam/` → Nginx → `127.0.0.1:8080`, **quitando el prefijo** (`/api/dam/health` llega como `/health`) | ASIR |
| Base de datos | La **propia BD de DAM en un contenedor** de la misma red de Compose, **sin puertos publicados** | DAM |
| Motor y versión de la BD | _(pendiente)_ | DAM |
| Lenguaje / framework | _(pendiente)_ | DAM |
| Variables de entorno | Nombres en `api/.env.example`; valores en `api/.env` del servidor (600) | ASIR |
| Versión desplegada | Etiqueta Git (`v0.2-demo-dam` para la demo del 11/12/2026) | DAM + ASIR |

## 2. Autenticación

- _(propuesta)_ Cabecera `X-API-Key: <clave>`, salvo `GET /health`, que es pública para la monitorización.
- La clave la genera ASIR en el servidor (`api/.env`, `API_KEY`). Nunca va en el código ni en GitHub.

## 3. Formato

- JSON en UTF-8, fechas en ISO 8601 (`2026-12-09T12:00:00Z`).
- Error común:

```json
{ "error": { "codigo": "NO_ENCONTRADO", "mensaje": "CVE no encontrado" } }
```

## 4. Endpoints (_propuesta_, la fuente de verdad es `docs/api/openapi.yaml`)

| Método | Ruta pública | Para qué |
|---|---|---|
| GET | `/api/dam/health` | Comprobar que la API está viva (monitorización) |
| GET | `/api/dam/vulnerabilidades` | Listado con filtros (`severidad`, `desde`, `pagina`) |
| GET | `/api/dam/vulnerabilidades/{cve_id}` | Detalle de un CVE |
| _…_ | | DAM completa los suyos |

`GET /api/dam/health` → `200`:

```json
{ "estado": "ok", "version": "1.0.0" }
```

## 5. Códigos HTTP

`200` OK · `400` petición mal formada · `401` falta o falla la API key · `404` no existe · `429` demasiadas peticiones (límite de Nginx) · `500` error interno · `503` la API no está disponible (lo devuelve Nginx si el contenedor está caído).

## 6. Preguntas abiertas para DAM

- [ ] Lenguaje / framework y motor y versión de la BD.
- [ ] ¿La API consulta el NVD por su cuenta o lee los CVE que sincroniza el servidor?
- [ ] ¿Qué endpoints va a consumir el panel web (IAW)?
- [ ] ¿Qué métodos HTTP usa (para limitar el resto en Nginx)?

## 7. Historial de cambios

| Fecha | Cambio | Aprobado por |
|---|---|---|
| 2026-12-09 | Borrador inicial | ASIR |
| 2026-12-09 | Ruta `/api/dam/`, puerto 8080, BD propia de DAM en Docker, GitHub como único canal | ASIR (pendiente DAM) |
