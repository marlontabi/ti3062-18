# TI3062 · Proyecto Integrador Cloud | NN 18

**Estudiante** Marlon Tabilo  
**Modalidad:** Trabajo individual  
**Institución:** INACAP  
**Caso académico:** Distribuidora Andes SpA (**empresa ficticia**)

## Descripción del proyecto

Distribuidora Andes SpA es una empresa ficticia dedicada a la distribución de abarrotes. Para el caso académico se plantea que necesita centralizar el registro de incidencias informáticas y proteger la información del negocio. Se implementó una solución en AWS con un servidor web público y una base de datos privada, junto con controles de acceso, auditoría, cifrado y recuperación.

El proyecto incluye **dos componentes distintos**:

1. **Sistema de gestión TI3062 (`index.html`)**: planificación, requerimientos, controles NIST, bitácora, pruebas, riesgos y exportación de PDF/JSON. Se publica como sitio estático en Cloudflare Pages y utiliza almacenamiento local del navegador (`localStorage`).
2. **Gestión de incidencias (`incidencias/index.php`)**: formulario PHP para registrar y listar incidencias, conectado a MariaDB alojada en AWS. Esta aplicación se ejecuta en EC2, **no** en Cloudflare Pages.

## Arquitectura implementada

| Componente | Configuración |
|---|---|
| VPC | `VPC-18` · `10.18.0.0/16` |
| Subred pública | `10.18.1.0/24` |
| Subred privada | `10.18.2.0/24` |
| Servidor web | EC2 `web-18` · IP privada `10.18.1.110` · Ubuntu Server, Apache y PHP |
| Servidor de base de datos | EC2 `bd-18` · IP privada `10.18.2.83` · Ubuntu Server y MariaDB |
| Base de datos | `ti3062_18` |
| Tablas relacionadas | `categorias` e `incidencias` |
| Conexión web → BD | TCP `3306`, restringida desde `sg-web-18` |

> **Versión de Ubuntu:** se utilizó una versión reciente de Ubuntu Server. La versión exacta debe confirmarse en ambas instancias con `cat /etc/os-release` antes de documentarla.
## Diagrama de arquitectura y flujo del sistema

El siguiente diagrama representa el funcionamiento de la solución
implementada para Distribuidora Andes SpA.

<img width="2720" height="2560" alt="flujo_simplificado_incidencias_aws" src="https://github.com/user-attachments/assets/03151a93-9c07-47a1-928e-5f4fea84242c" />

### Explicación del flujo

1. El usuario accede al sistema de gestión publicado en Cloudflare Pages.
2. Desde el sistema de gestión puede abrir la aplicación de incidencias alojada en AWS.
3. Apache y PHP reciben y procesan las solicitudes del usuario.
4. PHP se comunica con MariaDB mediante TCP 3306 dentro de la VPC.
5. MariaDB almacena las incidencias y devuelve los resultados al servidor web.
6. PHP presenta el listado actualizado al usuario.
7. Los respaldos de MariaDB se almacenan en un volumen EBS cifrado mediante LUKS.

La base de datos permanece en una subred privada,
sin acceso directo desde Internet.
### Flujo de una incidencia

1. El usuario abre el módulo de incidencias alojado en `web-18`.
2. Apache recibe la solicitud HTTP y PHP valida los datos del formulario.
3. PHP consulta o inserta registros en MariaDB a través de la red privada, por TCP 3306.
4. MariaDB almacena la incidencia y la relaciona con una categoría mediante clave foránea.
5. PHP presenta el listado actualizado al usuario.

El navegador **no accede directamente a MariaDB**.

## Tecnologías utilizadas

- **AWS:** VPC, subredes, Internet Gateway, EC2, Security Groups, EBS y snapshots.
- **Ubuntu Server:** sistema operativo de ambas instancias.
- **Apache + PHP:** servidor web y lógica de la aplicación dinámica.
- **MariaDB:** almacenamiento relacional de incidencias.
- **HTML, CSS y JavaScript:** interfaz del sistema de gestión.
- **GitHub:** repositorio del código fuente.
- **Cloudflare Pages:** publicación del sistema de gestión estático.

## Seguridad y recuperación

- Segmentación entre subred pública y privada; `bd-18` sin IP pública ni salida directa a Internet.
- Reglas de **Security Groups** y firewall **nftables**.
- Acceso SSH con claves **ED25519** y autenticación multifactor **TOTP** para administración.
- Grupos y usuarios Linux con permisos diferenciados y configuración de `sudoers`.
- Auditoría mediante **auditd**.
- Volumen EBS adicional protegido con **LUKS** para respaldos SQL.
- Respaldo diario programado con **cron**, comprobación de integridad y restauración de prueba en `ti3062_18_restore`.
- Snapshots manuales EBS de ambas instancias.

> La ejecución diaria automática debe supervisarse; el volumen LUKS debe estar abierto y montado para que el respaldo se guarde correctamente.

## Validaciones realizadas

| Prueba | Estado |
|---|---|
| P1 · Registro y consulta de incidencias | Completada |
| P2 · Escaneo externo con Nmap | Pendiente, no ejecutada |
| P3 · Comunicación web → MariaDB | Completada |
| P4 · BD sin salida directa a Internet | Completada |
| P5 · Rechazo SSH root/contraseña | Parcial; falta evidencia diferenciada |
| P6 · Rechazo administrativo sin TOTP | Parcial; falta evidencia concluyente del rechazo por segundo factor |
| P7 · Sudo no autorizado de `dev18` | Pendiente, no ejecutada |
| P8 · LUKS cerrado y respaldos inaccesibles | Completada |

No se presentan como aprobadas pruebas que no fueron ejecutadas.

## Estructura del repositorio

```text
ti3062-18/
├── index.html                # Sistema de gestión y exportación PDF/JSON
├── incidencias/
│   └── index.php            # Aplicación PHP conectada a MariaDB
└── README.md                # Documentación del proyecto
```

## Publicación

- **Cloudflare Pages (sistema de gestión):** [Sitio publicado](https://ti3062-18-6kv.pages.dev/)
- **AWS EC2 (incidencias):** el módulo `/incidencias/` se ejecuta en `web-18`. Su DNS público puede cambiar al reiniciar el laboratorio AWS Academy.

**Nota:** la publicación estática en Cloudflare Pages no ejecuta PHP. El enlace a incidencias debe dirigir al servidor EC2 actual y se debe comprobar antes de la defensa.

## Seguridad de credenciales

El archivo de configuración de conexión de la aplicación (`/etc/ti3062/db.php`) se mantiene fuera del directorio web. **No se deben publicar** contraseñas, claves `.pem`, claves ED25519 privadas, archivos `.env` con secretos ni respaldos que contengan datos sensibles.

## Limitaciones y mejoras futuras

- La arquitectura usa una sola zona de disponibilidad, sin alta disponibilidad entre AZ.
- La aplicación de incidencias utiliza HTTP; se recomienda implementar HTTPS/TLS.
- Se recomienda supervisar los respaldos automáticos, probar restauraciones periódicas y añadir monitoreo centralizado.
- Quedan pendientes P2, P7 y la mejora de evidencias de P5/P6.

---

**Trabajo individual académico TI3062 · NN 18.** Los datos de Distribuidora Andes SpA corresponden a un escenario ficticio; la infraestructura descrita fue implementada para el laboratorio de evaluación.
