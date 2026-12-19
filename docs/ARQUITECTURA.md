# Arquitectura del proyecto TechSupport ADSO

## 1. Descripción general

TechSupport ADSO es un sistema de gestión de órdenes de soporte tecnológico desarrollado con Laravel. Permite organizar las solicitudes de soporte y administrar su atención.

## 2. Arquitectura MVC

El proyecto utiliza el patrón Modelo-Vista-Controlador (MVC).

### Modelos (Model)

Representan los datos y gestionan la interacción con la base de datos mediante Eloquent ORM.

### Vistas (View)

Presentan la información al usuario mediante plantillas Blade.

### Controladores (Controller)

Procesan las solicitudes y coordinan la interacción entre modelos y vistas.

## 3. Organización del proyecto

- `app/Models`: modelos.
- `app/Http/Controllers`: controladores.
- `app/Http/Middleware`: middleware.
- `resources/views`: vistas Blade.
- `routes`: definición de rutas.
- `database/migrations`: migraciones.
- `database/seeders`: datos iniciales.
- `tests`: pruebas automatizadas.

## 4. Flujo de una solicitud

1. El usuario realiza una acción desde la interfaz.
2. Laravel recibe la solicitud mediante una ruta.
3. La ruta dirige la solicitud al controlador.
4. El controlador ejecuta la operación correspondiente.
5. El modelo interactúa con la base de datos cuando es necesario.
6. El controlador devuelve una vista o respuesta.

## 5. Beneficios de MVC

- Separación de responsabilidades.
- Organización del código.
- Facilidad de mantenimiento.
- Reutilización de componentes.
- Facilidad para ampliar y probar la aplicación.

## 6. Tecnologías

- PHP.
- Laravel.
- MySQL o MariaDB.
- Blade.
- HTML, CSS y JavaScript.
