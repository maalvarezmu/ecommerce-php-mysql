# Tienda en Línea — E-commerce Full-Stack

![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat&logo=tailwind-css&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-D22128?style=flat&logo=apache&logoColor=white)
![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat)

Tienda en línea de ropa donde los usuarios pueden registrarse, iniciar sesión, agregar productos a su carrito y realizar pedidos. Desarrollado con PHP, MySQL y Tailwind CSS.

## Funcionalidades

**Registro e inicio de sesión seguros** - Contraseñas encriptadas y protección contra ataques de SQL injection para garantizar la integridad de los datos de los usuarios.

**Carrito de compras** - Los usuarios autenticados pueden agregar productos, eliminarlos o ajustar la cantidad deseada.

**Pedidos** - Flujo completo de checkout: resumen del pedido y selección de dirección de envío.

**Panel de administración** - Gestión de productos y categorías, y visualización/actualización del estado de los pedidos realizados por los usuarios.

## Vista previa

![Vista previa 1](./public/img/preview.png)

## Comenzando

### Prerrequisitos

- [npm](https://nodejs.org/) — Gestor de paquetes de Node.js
- [Composer](https://getcomposer.org/) — Gestor de dependencias de PHP
- Servidor PHP y una base de datos MySQL configurados en tu entorno de desarrollo

### Instalación

1. Clona este repositorio:

   ```bash
   git clone https://github.com/maalvarezmu/ecommerce-php-mysql
   ```

2. Instala las dependencias:

   ```bash
   npm install
   composer install
   ```

3. Compila los estilos de Tailwind CSS:

   ```bash
   npm run build
   ```

4. Configura la conexión a la base de datos en `config/Database.php`:

   ```php
   define("SERVER", "localhost");
   define("DATABASE", "nombre_de_la_base_de_datos");
   define("USERNAME", "tu_usuario");
   define("PASSWORD", "tu_contraseña");
   ```

5. Ejecuta el script SQL `database/database.sql` en tu servidor MySQL para crear la base de datos y las tablas necesarias.

6. Crea la carpeta `uploads` dentro de `public/img` y asegúrate de darle permisos de lectura/escritura al servidor — se usa para almacenar las imágenes de los productos.

## Iniciar el proyecto

El proyecto fue diseñado para practicar Virtual Hosts de Apache, por lo que se necesita configurar uno para acceder a la aplicación.

<details>
<summary><strong>Configuración en Windows (XAMPP)</strong></summary>

1. Verifica que esta línea esté descomentada en `httpd.conf`:

   ```bash
   LoadModule vhost_alias_module modules/mod_vhost_alias.so
   ```

2. En `apache/conf/extra/httpd-vhosts.conf`, agrega:

   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:\xampp\htdocs\nombre_del_proyecto\public"
       ServerName nombre_del_proyecto.test
       <Directory "C:\xampp\htdocs\nombre_del_proyecto\public">
           DirectoryIndex index.php
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

3. Edita `C:\Windows\System32\drivers\etc\hosts` y agrega:

   ```bash
   127.0.0.1 nombre_del_proyecto.test
   ```

4. Reinicia Apache y accede a `http://nombre_del_proyecto.test`.

</details>

<details>
<summary><strong>Configuración en Linux (httpd)</strong></summary>

1. En `/etc/httpd/conf/httpd.conf`, agrega:

   ```apache
   <VirtualHost *:80>
       DocumentRoot "/var/www/html/nombre_del_proyecto/public"
       ServerName nombre_del_proyecto.test
       ServerAlias www.nombre_del_proyecto.test
       <Directory "/var/www/html/nombre_del_proyecto/public">
           Options Indexes FollowSymLinks
           AllowOverride all
           Require all granted
           DirectoryIndex index.php
       </Directory>
   </VirtualHost>
   ```

2. Edita `/etc/hosts` y agrega:

   ```bash
   127.0.0.1   www.nombre_del_proyecto.test nombre_del_proyecto.test
   ```

3. Reinicia Apache:

   ```bash
   sudo systemctl restart httpd
   ```

4. Accede a `http://nombre_del_proyecto.test`.

</details>

## Construido con

- [PHP](https://www.php.net/) — Lenguaje de backend
- [MySQL](https://www.mysql.com/) — Gestor de base de datos
- [Tailwind CSS](https://tailwindcss.com/) — Framework CSS

## Más vistas previas

![Vista previa 2](./public/img/preview2.png)
![Vista previa 3](./public/img/preview3.png)

## Contribuyendo

Aprecio cualquier sugerencia para mejorar el contenido de este proyecto. Si deseas contribuir, por favor crea un "issue" en el repositorio o contáctame directamente. Valoraré tus aportes para mejorar este repositorio.

## Licencia proyecto

Los códigos incluidos en este proyecto están bajo la Licencia MIT. Para obtener más información, consulta el archivo [LICENSE](LICENSE) en la raíz del repositorio.

## Licencia de terceros

Las imágenes utilizadas en este proyecto han sido obtenidas de Pexels.com, un sitio web que ofrece fotos de alta calidad de dominio público sin restricciones de licencia. Aunque no es necesario dar atribución en muchos casos, quiero reconocer y agradecer a la comunidad de Pexels por proporcionar recursos visuales gratuitos.

Para obtener más información sobre la licencia de las imágenes específicas utilizadas en este proyecto, consulta las políticas de licencia en el sitio web de Pexels: [Pexels License](https://www.pexels.com/license/).

