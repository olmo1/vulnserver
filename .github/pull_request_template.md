## Qué se cambia

<!-- Resumen breve del cambio y por qué se hace -->

Closes #

## Carpeta / módulo

- [ ] `api/` (DAM)
- [ ] `web/` (IAW)
- [ ] `db/` (BD)
- [ ] `infra/` (ASIR)
- [ ] `docs/`

## Cómo se ha probado

<!-- Comandos ejecutados y resultado obtenido. Ejemplo:
$ docker compose up -d && curl -s http://127.0.0.1:8080/health
{"status":"ok"}
-->

## Capturas

<!-- Arrastra aquí las capturas de la prueba -->

## Checklist general

- [ ] No hay contraseñas, tokens ni claves privadas (el repositorio es público).
- [ ] Si cambia la API, está actualizado `docs/api/openapi.yaml`.
- [ ] Si afecta a otra carpeta, lo revisa su responsable (ver `.github/CODEOWNERS`).
- [ ] Las 4 comprobaciones automáticas del pull request están en verde.

## Solo si toca `api/` (DAM)

- [ ] La API se publica como `"127.0.0.1:8080:8080"` (nunca `"8080:8080"`).
- [ ] La BD no tiene `ports:`.
- [ ] Las variables van con `env_file: .env` y sus nombres están en `api/.env.example`, sin valores.
- [ ] El contenedor no corre como `root`.
- [ ] Existe `GET /health` y responde `200`.
- [ ] `docker compose up -d` arranca en limpio en local.
