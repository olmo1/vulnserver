# infra · ASIR

Sistemas del servidor, separado por módulo:

- `aso/`: sistema operativo (netplan, usuarios, scripts, cron, autoinstall)
- `sri/`: servicios de red (Nginx, BIND)
- `sad/`: seguridad (SSH, UFW, Fail2ban, TLS, proxy de `/api/dam/`)
- `ansible/`: automatización del despliegue

**Regla de oro:** las rutas copian las del servidor. `infra/sri/nginx/sites-available/vulnserver` va a `/etc/nginx/sites-available/vulnserver`.
