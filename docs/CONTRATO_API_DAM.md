# Contrato de integración ASIR ↔ DAM

> **Estado: BORRADOR.** Lo que está marcado como _propuesta_ hay que validarlo con DAM. Cuando ambos equipos lo aprueben, se cambia el estado a **ACORDADO** y cualquier cambio posterior se hace mediante PR.

## 1. Despliegue

| Dato | Valor | Responsable |
|---|---|---|
| Dónde corre la API | _(propuesta)_ en el mismo servidor, detrás de Nginx | ASIR + DAM |
| Puerto interno de la API | _(pendiente)_ | DAM |
| Ruta pública | _(propuesta)_ `https://vulnserver.local/api/` → `proxy_pass` al puerto interno | ASIR |
| Lenguaje / framework | _(pendiente)_ | DAM |
| Base de datos | MariaDB del servidor; DAM recibe un usuario con permisos mínimos | ASIR |
| Reglas UFW | El puerto interno NO se abre a la LAN; solo Nginx lo alcanza vía localhost | ASIR |

## 2. Autenticación

- _(propuesta)_ Cabecera `X-API-Key: <clave>`.
- La clave se guarda en `.env` (`DAM_API_KEY`) y nunca en el código.

## 3. Formato

- JSON en UTF-8, fechas en ISO 8601 (`2026-12-09T12:00:00Z`).
- Versionado en la ruta: `/api/v1/...`.
- Respuesta de error común:

```json
{ "error": { "codigo": "NO_ENCONTRADO", "mensaje": "CVE no encontrado" } }
```

## 4. Endpoints (_propuesta_)

| Método | Ruta | Para qué | Estado |
|---|---|---|---|
| GET | `/api/v1/health` | Comprobar que la API está viva (monitorización) | propuesta |
| GET | `/api/v1/vulnerabilidades` | Listado con filtros (`severidad`, `desde`, `pagina`) | propuesta |
| GET | `/api/v1/vulnerabilidades/{cve_id}` | Detalle de un CVE | propuesta |
| _…_ | | DAM completa los suyos | |

Ejemplo de `GET /api/v1/health`:

```json
{ "estado": "ok", "version": "1.0.0" }
```

## 5. Códigos HTTP

`200` OK · `400` petición mal formada · `401` falta o falla la API key · `404` no existe · `500` error interno.

## 6. Preguntas abiertas para DAM

- [ ] ¿Qué puerto y qué tecnología usa la API?
- [ ] ¿La API lee los CVE que el servidor sincroniza del NVD o los consulta ella?
- [ ] ¿Qué tablas necesita en MariaDB y con qué permisos?
- [ ] ¿Qué endpoints va a consumir el panel?

## 7. Historial de cambios

| Fecha | Cambio | Aprobado por |
|---|---|---|
| 2026-12-09 | Borrador inicial | ASIR |
