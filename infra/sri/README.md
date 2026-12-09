# infra/sri · Servicios de red

Las rutas copian las del servidor:

- `nginx/sites-available/vulnserver` → `/etc/nginx/sites-available/vulnserver`
- `nginx/snippets/`, `nginx/conf.d/` → `/etc/nginx/...`
- `bind/named.conf.*` y `bind/zones/` → `/etc/bind/...`
