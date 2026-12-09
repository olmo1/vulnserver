# infra/sad/tls · Certificados del laboratorio

## Qué va en esta carpeta

| Archivo | ¿Se sube? | Motivo |
|---|---|---|
| `ca.crt` | **Sí** | Parte pública de la CA del laboratorio, *VulnServer Lab Root CA*. Hace falta para que los equipos confíen en `https://vulnserver.local`. |
| `*.cnf` | **Sí** | Configuración de OpenSSL usada para generar la CA y el certificado del servidor. |
| `ca.key` | **Nunca** | Clave privada de la CA: con ella cualquiera podría firmar certificados de confianza. |
| `vulnserver.key` | **Nunca** | Clave privada del servidor web. |
| `ca.srl` | **Nunca** | Contador de números de serie de la CA; solo tiene sentido en el servidor. |

`.gitignore` ya excluye `*.key`, `*.pem` y `*.srl`, pero la regla es no intentarlo: las claves privadas solo existen en el servidor.

> `ca.crt` lo sube ASIR desde el servidor. Si aún no está en esta carpeta, todavía no se ha subido.

## Comprobar la huella antes de instalar

Antes de instalar la CA hay que comprobar que es la nuestra. La huella SHA-1 correcta es:

```
23:F4:55:71:5A:45:F5:94:36:40:B5:6D:55:C8:8C:0F:85:D4:92:DC
```

En Linux (o en Windows con Git Bash):

```bash
openssl x509 -in ca.crt -noout -subject -fingerprint -sha1
```

En Windows (PowerShell o CMD):

```powershell
certutil -dump ca.crt
```

En la salida de `certutil`, la línea **Cert Hash(sha1)** (o **Hash de certificado(sha1)** si Windows está en español) tiene que coincidir con la huella de arriba, sin los `:`.

Alternativa en PowerShell, que muestra solo la huella SHA-1 (sin `:` y en mayúsculas):

```powershell
(New-Object System.Security.Cryptography.X509Certificates.X509Certificate2 "ca.crt").Thumbprint
```

.NET resuelve las rutas relativas desde su propio directorio, que no siempre coincide con la carpeta de PowerShell. Si da error de archivo no encontrado, usad la ruta completa: `"$PWD\ca.crt"`.

Si no coincide, **no se instala** y se avisa abriendo una issue.

## Instalar la CA en Windows

Desde la carpeta donde esté `ca.crt`, en una consola normal (no hace falta administrador, se instala solo para tu usuario):

```powershell
certutil -user -addstore Root ca.crt
```

Windows pedirá confirmación en una ventana de aviso de seguridad. Después hay que cerrar y volver a abrir el navegador.

## Instalar la CA en Linux (Ubuntu/Debian)

La extensión tiene que ser `.crt` para que `update-ca-certificates` la recoja:

```bash
sudo cp ca.crt /usr/local/share/ca-certificates/vulnserver-lab-root-ca.crt
sudo update-ca-certificates
```

La salida debe indicar `1 added`. Para probarlo:

```bash
curl -s https://vulnserver.local/api/dam/health
```

Si responde sin error de certificado, la CA está instalada. Firefox usa su propio almacén: allí hay que importarla en *Ajustes → Privacidad y seguridad → Certificados → Ver certificados → Autoridades → Importar*.
