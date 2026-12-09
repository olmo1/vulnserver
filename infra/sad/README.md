# infra/sad · Seguridad

- `ssh/`: `sshd_config` (sin claves privadas)
- `ufw/`: reglas
- `fail2ban/`: jails y filtros
- `tls/`: **solo** `ca.crt` y los `.cnf`. Las claves privadas no se suben nunca.
- Proxy inverso de `/api/dam/` hacia `127.0.0.1:8080`.
