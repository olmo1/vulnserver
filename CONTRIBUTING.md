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
