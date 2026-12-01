
# NexusTech - Docker

## Descripción

NexusTech es un sistema web de registro de personas que permite
guardar, consultar, editar y eliminar información mediante
una base de datos MySQL.

El proyecto se encuentra desplegado mediante contenedores Docker.

## Tecnologías utilizadas

- HTML, CSS y JavaScript
- PHP
- Apache
- MySQL
- Docker
- Docker Compose
- Composer
- Gmail API
- Git y GitHub
- Ubuntu

## Funcionalidades

- Registro de personas.
- Consulta de registros.
- Edición de información.
- Eliminación de registros.
- Notificaciones mediante Gmail API.
- Protección de credenciales mediante variables de entorno.

## Instalación

Clonar el repositorio:

    git clone https://github.com/thechappy07/NexusTech-Docker.git
    cd NexusTech-Docker

Crear el archivo de configuración:

    cp .env.example .env

Configurar las credenciales correspondientes en el archivo .env.

Construir e iniciar los contenedores:

    docker compose up -d --build

Instalar las dependencias de PHP:

    docker compose exec web composer install

## Acceso al sistema

Abrir en el navegador:

    http://localhost:8080/

## Base de datos

- Motor: MySQL
- Base de datos: nexustech
- Tabla principal: registros
- Puerto interno: 3306

Para utilizar el sistema se requiere inicializar la estructura
de la base de datos.

## Seguridad

Las credenciales, tokens y respaldos privados se encuentran
excluidos del repositorio mediante el archivo .gitignore.

## Observaciones

La integración con Gmail API está implementada.
La renovación de la autorización queda pendiente de validación.

## Objetivo

Implementar y administrar un servidor web mediante
contenedores Docker, facilitando su instalación,
mantenimiento y portabilidad.
