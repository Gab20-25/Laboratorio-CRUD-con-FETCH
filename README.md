# Laboratorio CRUD con Fetch API

## Introduccion
En este laboratorio se implemento un sistema de gestion de productos utilizando PHP orientado a objetos, MySQL y la API Fetch de JavaScript. El objetivo principal fue construir un CRUD completo (Crear, Leer, Actualizar, Eliminar) mediante peticiones asincronas con Fetch API, complementado con buenas practicas de seguridad como consultas preparadas con PDO, validaciones en cliente y servidor, y respuestas en formato JSON.

## Objetivo del Laboratorio
* Implementar operaciones CRUD completas sobre una tabla de productos.
* Utilizar la API Fetch de JavaScript para comunicacion asincrona con el servidor.
* Crear una clase DB con conexion segura a MySQL usando PDO.
* Centralizar la logica del backend mediante estructuras switch en PHP.
* Aplicar validaciones tanto en el cliente (JavaScript) como en el servidor (PHP).
* Mostrar alertas amigables al usuario con SweetAlert2.
* Proteger las consultas SQL contra inyecciones usando sentencias preparadas.

## Tecnologias Utilizadas
* Backend: PHP (OOP)
* Base de Datos: MySQL (WAMP)
* Frontend: JavaScript (Fetch API / FormData), HTML5
* Estilos y UI: Bootstrap 5, Bootstrap Icons
* Alertas: SweetAlert2

## Estructura del Proyecto
```text
laboratorio-crud/
├── Modelo/
│   ├── conexion.php
│   └── Productos.php
├── js/
│   └── script.js
├── index.html
└── registrar.php
```

## Base de Datos
Ejecuta el siguiente script para crear la base de datos y la tabla necesaria:
```
CREATE DATABASE IF NOT EXISTS productosdb;
USE productosdb;
CREATE TABLE productos (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    codigo   VARCHAR(20)   NOT NULL,
    producto VARCHAR(100)  NOT NULL,
    precio   DECIMAL(10,2) NOT NULL,
    cantidad INT           NOT NULL
);
```

## Instalacion y Configuracion
1. Copiar la carpeta del proyecto dentro de la carpeta www de WAMP (C:\wamp64\www\laboratorio-crud\).
2. Asegurarse de que WAMP este corriendo.
3. Crear la base de datos ejecutando el codigo SQL en phpMyAdmin.
4. Verificar las credenciales de conexion en Modelo/conexion.php:
   ```
   private $host     = 'localhost';
   private $dbname   = 'productosdb';
   private $usuario  = 'root';
   private $password = '';
   ```
6. Acceder desde el navegador en: http://localhost/laboratorio-crud/index.html

## Flujo del Sistema
1. El usuario ingresa datos en el formulario.
2. Al presionar Registrar, JavaScript crea un FormData y lo envia via Fetch a registrar.php.
3. El servidor valida los datos y ejecuta la operacion segun el switch.
4. El servidor retorna una respuesta JSON.
5. JavaScript procesa la respuesta y muestra una alerta con SweetAlert2.
6. La tabla se recarga automaticamente.

## Descripcion de Archivos
- Modelo/conexion.php: Clase DB con patron Singleton, conexion PDO.
- Modelo/Productos.php: Clase Producto con metodos CRUD.
- registrar.php: Recibe peticion POST, ejecuta switch(accion) y retorna JSON.
- index.html: Formulario y tabla de listado.
- js/script.js: Captura eventos, envia Fetch y procesa respuesta.

## Acciones Disponibles
- Guardar (POST): Registra nuevo producto.
- Modificar (POST): Actualiza producto existente.
- Buscar (POST): Filtra productos.
- Listar (POST): Retorna todos los productos.
- Eliminar (POST): Elimina producto con confirmacion.

## Dificultades y Soluciones
- Problema: Conflicto en validacion de cantidad minima al editar.
- Solucion: Ajuste dinamico del atributo min del campo cantidad segun el modo (edicion vs guardado).

## Conclusiones
La implementacion permitio comprender la comunicacion asincrona entre frontend y backend. La arquitectura con respuestas JSON facilita una interfaz dinamica sin recargas, y el uso de clases con PDO garantiza seguridad y mantenibilidad.

## Referencias
- Repositorio base FETCH: https://github.com/Salomon2514/EjemplosFetch/tree/main/Ejemplo
- Guias de laboratorio proporcionadas por la profesora

## Informacion del Estudiante
- Integrante: Gabriel Ah Chu, Idianeth Hanna
- Correo: gabriel.ahchu@utp.ac.pa
- Curso: Desarrollo de Software 7
- Profesora: Irina Fong
- Fecha de Entrega: 16 de junio de 2026
