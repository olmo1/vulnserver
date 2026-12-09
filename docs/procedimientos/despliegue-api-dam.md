# Despliegue de la API de DAM (VulnFollowUp) en el servidor

Procedimiento que sigue ASIR para desplegar la API de DAM en el servidor. La API queda escuchando solo en `127.0.0.1:8080` y se publica hacia fuera únicamente a través de Nginx, en `https://vulnserver.local/api/dam/`.

Requisitos previos: Docker y Docker Compose instalados, Nginx con el *virtual host* HTTPS de `vulnserver.local` funcionando y la CA del laboratorio instalada en el equipo desde el que se prueba (ver [`infra/sad/tls/README.md`](../../infra/sad/tls/README.md)).

## 1. Descargar el repositorio

Se clona el repositorio en `/srv/vulnserver`, que es donde vive el código en el servidor.

```bash
sudo git clone https://github.com/olmo1/vulnserver.git /srv/vulnserver
```

## 2. Situarse en la versión que se despliega

Se despliega siempre una etiqueta, nunca `main` directamente, para saber exactamente qué versión está en producción y poder volver atrás.

```bash
cd /srv/vulnserver && sudo git checkout v0.2-demo-dam
```

## 3. Crear el archivo `.env`

Se crea `.env` vacío con permisos `600` (solo `root` puede leerlo). Se rellena **en el servidor** con los nombres de `api/.env.example`; los valores no están en Git.

```bash
cd api && sudo install -m 600 /dev/null .env
```

Cada contraseña o secreto se genera con:

```bash
openssl rand -base64 24
```

## 4. Arrancar los contenedores

Se construyen y arrancan los contenedores en segundo plano y se comprueba que están `running` (o `healthy`).

```bash
sudo docker compose up -d && sudo docker compose ps
```

## 5. Comprobar la API en local

Se llama al endpoint de salud directamente en el puerto interno; tiene que responder sin error.

```bash
curl -s http://127.0.0.1:8080/health
```

## 6. Comprobar que el puerto no está expuesto a la LAN

Se comprueba que el puerto 8080 escucha solo en `127.0.0.1`. Si aparece `0.0.0.0:8080` o `[::]:8080`, el `docker-compose.yml` está mal y se para el despliegue.

```bash
sudo ss -tlnp | grep 8080
```

## 7. Publicar la API a través de Nginx

En el *virtual host* HTTPS de `vulnserver.local` (`infra/sri/nginx/sites-available/vulnserver` → `/etc/nginx/sites-available/vulnserver`) se añade un `upstream` hacia `127.0.0.1:8080` y una `location /api/dam/`. La barra final de `proxy_pass` quita el prefijo: `/api/dam/health` llega a la API como `/health`.

```nginx
upstream dam_api {
    server 127.0.0.1:8080;
}

server {
    # ... configuración HTTPS existente de vulnserver.local ...

    location /api/dam/ {
        proxy_pass http://dam_api/;
        proxy_set_header Host              $host;
        proxy_set_header X-Real-IP         $remote_addr;
        proxy_set_header X-Forwarded-For   $remote_addr;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

`X-Forwarded-For` se fija a `$remote_addr` en lugar de `$proxy_add_x_forwarded_for`: así la API recibe la IP real de la conexión y el cliente no puede falsearla enviando su propia cabecera `X-Forwarded-For`.

> **Nota:** este bloque es el mínimo para que la API funcione detrás de Nginx. La configuración definitiva y endurecida del proxy (límite de peticiones, respuesta `503` en JSON si cae el contenedor y métodos HTTP permitidos) es responsabilidad de SAD e irá en `infra/sad/`.

Se valida la sintaxis y, solo si es correcta, se recarga Nginx sin cortar las conexiones.

```bash
sudo nginx -t && sudo systemctl reload nginx
```

## 8. Comprobar la API a través de Nginx

Se prueba la URL pública por HTTPS; tiene que dar la misma respuesta que en el paso 5.

```bash
curl -s https://vulnserver.local/api/dam/health
```

## Actualizar a otra versión

Se descargan las etiquetas nuevas, se cambia a la que toca y se reconstruyen los contenedores.

```bash
cd /srv/vulnserver
sudo git fetch --tags
sudo git checkout <etiqueta>
cd api && sudo docker compose up -d --build
```

Después se repiten las comprobaciones de los pasos 5, 6 y 8.

## Volver atrás si falla

Si la nueva versión falla, se vuelve a la etiqueta anterior y se reconstruye. El `.env` no se toca porque no está en Git.

```bash
cd /srv/vulnserver
sudo git checkout <etiqueta anterior>
cd api && sudo docker compose up -d --build
```

Cualquier fallo se registra como issue con la plantilla *Incidencia de despliegue*.

## Capturas para la entrega

| # | Qué se captura | Comando o pantalla |
|---|---|---|
| 1 | Versión desplegada y PR de DAM que la integra | `git log -1 --decorate` + pull request de DAM en GitHub |
| 2 | Configuración de Docker y permisos del `.env` | `docker-compose.yml` y `ls -l .env` (debe salir `-rw-------`, 600) |
| 3 | Contenedores en marcha | `docker compose ps` |
| 4 | Puerto 8080 solo en local | `ss -tlnp \| grep 8080` |
| 5 | Proxy inverso en Nginx | Bloque `location /api/dam/` y salida de `nginx -t` |
| 6 | API accesible por HTTPS | `curl https://vulnserver.local/api/dam/health` |
| 7 | Uso real desde DAM | Petición a la API desde el equipo de DAM |
