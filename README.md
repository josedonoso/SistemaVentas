# Sistema de Ventas

Este es un sistema de gestión de ventas desarrollado en PHP, diseñado para administrar productos, clientes, ventas y reportes de manera eficiente.

## Características

- **Gestión de Ventas:** Creación, visualización y listado de ventas.
- **Control de Inventario:** Administración de productos, incluyendo stock y precios.
- **Gestión de Clientes:** Registro y seguimiento de la información de los clientes.
- **Reportes:** Generación de reportes de ventas, balances diarios y mensuales.
- **Control de Acceso:** Roles de usuario para administradores y vendedores.
- **Interfaz Moderna:** Interfaz de usuario responsiva y amigable construida con Bootstrap 5.

## Tecnologías Utilizadas

- **Backend:** PHP 8.0+
- **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Base de Datos:** MySQL / MariaDB
- **Servidor Web:** Apache (comúnmente usado con XAMPP o MAMP)

## Instalación

Siga estos pasos para configurar el proyecto en su entorno de desarrollo local:

1.  **Clonar el Repositorio:**
    ```bash
    git clone <url-del-repositorio>
    ```

2.  **Configurar el Servidor Web:**
    - Coloque los archivos del proyecto en el directorio `htdocs` de su servidor web (por ejemplo, `/Applications/MAMP/htdocs/sistema`).

3.  **Base de Datos:**
    - Cree una nueva base de datos en su gestor de base de datos (phpMyAdmin, por ejemplo).
    - Importe el archivo `ventas.sql` que se encuentra en `config/BASE DE DATOS/` para crear la estructura de tablas y datos iniciales.

4.  **Configurar la Conexión a la Base de Datos:**
    - Edite el archivo `config/Conexion.php` y actualice las credenciales de la base de datos (`$host`, `$dbname`, `$username`, `$password`) para que coincidan con su configuración local.

5.  **Acceder a la Aplicación:**
    - Inicie su servidor web (Apache y MySQL).
    - Abra su navegador y navegue a `http://localhost/sistema` (o la URL correspondiente a su configuración).

## Estructura del Proyecto

- **/app:** Contiene la lógica principal de la aplicación, dividida en:
  - **/controlador:** Maneja las solicitudes del usuario y la lógica de negocio.
  - **/modelo:** Interactúa con la base de datos y representa los datos.
  - **/vista:** Contiene los archivos de la interfaz de usuario (vistas, parciales, assets).
- **/config:** Archivos de configuración, incluyendo la conexión a la base de datos y el archivo SQL.
- **/js:** Archivos JavaScript para funcionalidades específicas del frontend.
- **/respaldo:** Archivos de respaldo y scripts de depuración.
- **index.php:** Punto de entrada principal de la aplicación.
