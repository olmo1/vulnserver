<img src="docs/img/portada.png" alt="VulnServer: panel para gestionar las vulnerabilidades de los servidores de una empresa" width="100%">

VulnServer reúne en un panel los servidores de una empresa, las vulnerabilidades (CVE) de cada uno y su estado. Los datos de cada CVE salen del NVD, la base de datos oficial del NIST.

Es el proyecto intermodular de 2.º de ASIR y DAM en Nebrija, y está **en curso**.

| Cuadro de mando | Vulnerabilidades por gravedad |
|:---:|:---:|
| <img src="docs/img/cuadro.png" alt="Cuadro de mando con 5 servidores, 15 vulnerabilidades y 2 críticas sin resolver"> | <img src="docs/img/lista.png" alt="Lista de vulnerabilidades con servidor, gravedad, estado y CVSS"> |

## Cómo funciona

```mermaid
flowchart LR
    U[Navegador] -->|HTTPS| N[Nginx]
    N --> P[Panel en PHP]
    P --> B[(MariaDB)]
    P -->|HTTPS| V[API del NVD]
    P --> D[API de DAM]
```

Si el NVD o la API de DAM no responden, el panel avisa y sigue funcionando. Las respuestas del NVD se guardan 24 horas, así que un CVE ya consultado se puede ver sin conexión.

<p align="center"><img src="docs/img/cve.png" alt="Ficha de CVE-2021-44228 (Log4Shell) con los datos del NVD y el servidor afectado" width="700"></p>

## Seguridad del panel

| Riesgo | Medida |
|---|---|
| Inyección SQL | Consultas preparadas con PDO |
| XSS | Escape del HTML y Content-Security-Policy |
| CSRF | Token en todos los formularios |
| Robo de sesión | Cookie `Secure`, `HttpOnly` y `SameSite=Strict`, y cierre a los 30 minutos sin uso |
| Fuerza bruta | Los accesos fallidos van a un log que lee Fail2ban |
| Permisos | Dos roles, admin y técnico, comprobados en el servidor |

## Estado

| Parte | Estado |
|---|---|
| Panel web y consulta al NVD | Funciona en la máquina virtual de pruebas |
| API de DAM | Probada con una API simulada |
| Despliegue en el servidor físico | Pendiente |

## Estructura

| Carpeta | Contenido |
|---|---|
| [`web/`](web) | Panel en PHP. Nginx solo sirve `web/public/` |
| [`api/`](api) | API VulnFollowUp, del equipo de DAM |
| [`db/`](db) | Base de datos |
| [`infra/`](infra) | Configuración del servidor |
| [`docs/`](docs) | [Contrato de la API](docs/CONTRATO_API_DAM.md) y [guía de despliegue](docs/procedimientos/despliegue-api-dam.md) |

Cada cambio entra por pull request y pasa cuatro comprobaciones automáticas: secretos, Docker Compose, OpenAPI y scripts de Bash.

## Equipo

- **Panel web:** Pablo Rodríguez del Olmo, Adrián Krasimirov Mirchev y Rodrigo Martín López.
- **API VulnFollowUp:** equipo de DAM.
- **Servidor:** varios equipos de 2.º de ASIR.

¿Vas a colaborar? Las normas están en [`CONTRIBUTING.md`](CONTRIBUTING.md).
