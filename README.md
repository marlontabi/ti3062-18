# Proyecto Integrador Cloud TI3062

## Evaluación 4 - NN 18

Proyecto académico desarrollado para la asignatura TI3062 de INACAP.

## Descripción

Implementación de una infraestructura segura en Amazon Web Services (AWS), utilizando Ubuntu Server 24.04 LTS, Apache, PHP y MariaDB.

El proyecto incluye una aplicación web de gestión de incidencias informáticas y un sistema de gestión del proyecto.

## Arquitectura AWS

- VPC: VPC-18
- Red principal: 10.18.0.0/16
- Subred pública: 10.18.1.0/24
- Subred privada: 10.18.2.0/24
- Servidor web: web-18
- Servidor de base de datos: bd-18

## Tecnologías utilizadas

- Amazon Web Services (AWS)
- Amazon EC2
- Ubuntu Server 24.04 LTS
- Apache HTTP Server
- PHP
- MariaDB
- HTML, CSS y JavaScript
- GitHub

## Seguridad implementada

- Security Groups
- Segmentación de red
- SSH con claves ED25519
- Autenticación multifactor TOTP
- Firewall nftables
- Auditoría con auditd
- Cifrado de almacenamiento LUKS
- Respaldos y restauración de MariaDB
- Snapshots de Amazon EBS

## Aplicaciones

### Sistema de gestión del proyecto

Archivo: index.html

Permite administrar la planificación, los controles NIST, las evidencias y las pruebas de seguridad.

Incluye exportación de información mediante PDF y JSON.

### Gestión de incidencias

Archivo: incidencias/index.php

Aplicación PHP conectada a MariaDB que permite:

- Registrar incidencias informáticas.
- Seleccionar categorías.
- Almacenar registros.
- Consultar las incidencias registradas.

Base de datos: ti3062_18

Tablas:
- categorias
- incidencias

## Estructura del repositorio

- index.html: sistema de gestión del proyecto.
- incidencias/index.php: aplicación dinámica PHP.
- README.md: documentación general.

## Seguridad de credenciales

Las credenciales de MariaDB se almacenan fuera del directorio público del servidor.

No se incluyen claves privadas, contraseñas ni archivos de configuración sensibles en este repositorio.

## Estado del proyecto

Infraestructura AWS implementada y aplicación dinámica funcional.

Proyecto desarrollado con fines académicos.
