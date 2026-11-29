<h1>Proyecto Laravel 13 con Vite y Bootstrap</h1>

<p>
Este proyecto está construido con <strong>Laravel 13</strong> e incluye el sistema de autenticación proporcionado por <code>laravel/ui</code>. Además, utiliza <strong>Vite</strong> para la compilación de assets y <strong>Bootstrap</strong> para el diseño frontend.
</p>

<h2>Requisitos previos</h2>
<p>
Antes de iniciar, asegúrate de tener instalados los siguientes requisitos en tu servidor o entorno local:
</p>
<ul>
  <li><strong>Servidor web:</strong> Apache (con <code>mod_rewrite</code>) o Nginx</li>
  <li><strong>PHP:</strong> Versión 8.3 o superior (con extensiones <code>ctype</code>, <code>curl</code>, <code>dom</code>, <code>fileinfo</code>, <code>filter</code>, <code>gd</code>, <code>mbstring</code>, <code>openssl</code>, <code>pcre</code>, <code>pdo</code>, <code>pdo_mysql</code>, <code>session</code>, <code>tokenizer</code>, <code>xml</code>, <code>zip</code>)</li>
  <li><strong>Base de datos:</strong> MySQL 8.0+ (o MySQL 5.7+ / MariaDB 10.3+)</li>
  <li><strong>Composer:</strong> Versión 2.2 o superior</li>
  <li><strong>Node.js y npm:</strong> Node.js 20.19+ (o 22+) y npm (requerido por Vite 8)</li>
</ul>

<h2>Instalación del proyecto</h2>
<p>Sigue los siguientes pasos para instalar y configurar el proyecto en tu entorno local o en un servidor:</p>

<ol>
  <li><strong>Clonar el repositorio:</strong>
    <pre><code>git clone https://github.com/joenpusa/JAC_LaravelMVC.git</code></pre>
  </li>

  <li><strong>En el directorio del proyecto, instalar dependencias de PHP con Composer:</strong>
    <pre><code>composer install</code></pre>
    <p>En producción:</p>
    <pre><code>composer install --no-dev --optimize-autoloader</code></pre>
  </li>

  <li><strong>Instalar dependencias de JavaScript con npm:</strong>
    <pre><code>npm install</code></pre>
  </li>

  <li><strong>Compilar assets con Vite:</strong>
    <p>Para entorno de desarrollo (con recarga en vivo):</p>
    <pre><code>npm run dev</code></pre>
    <p>Para compilación optimizada en producción:</p>
    <pre><code>npm run build</code></pre>
  </li>

  <li><strong>Configurar el archivo <code>.env</code>:</strong>
    <p>Copia el archivo <code>.env.example</code> y renómbralo como <code>.env</code>:</p>
    <pre><code>cp .env.example .env</code></pre>
    <p>Luego, configura las variables de entorno necesarias (base de datos, <code>APP_URL</code>, correo, etc.).</p>
  </li>

  <li><strong>Generar la clave de la aplicación:</strong>
    <pre><code>php artisan key:generate</code></pre>
  </li>

  <li><strong>Configurar la base de datos y enlace simbólico de almacenamiento:</strong>
    <p>Asegúrate de tener la base de datos creada y configurada en el archivo <code>.env</code>. Luego, ejecuta las migraciones y crea el enlace a <code>storage</code>:</p>
    <pre><code>php artisan migrate
php artisan storage:link</code></pre>
  </li>

  <li><strong>Iniciar el servidor local de Laravel:</strong>
    <pre><code>php artisan serve</code></pre>
    <p>Si estás utilizando Apache o Nginx, asegúrate de configurar correctamente el servidor web para apuntar al directorio <code>public/</code> del proyecto.</p>
  </li>
</ol>

<h2>Autenticación</h2>
<p>
Este proyecto utiliza la autenticación de <code>laravel/ui</code> con validación de usuario activo (<code>activo = 1</code>). El registro público se encuentra deshabilitado en <code>routes/web.php</code> (la gestión de usuarios se realiza desde el módulo interno <code>/users</code>):
</p>
<ul>
  <li><code>/login</code> — Inicio de sesión</li>
  <li><code>/password/reset</code> — Recuperación de contraseña</li>
  <li><code>/password/change</code> — Cambio de contraseña para usuarios autenticados</li>
</ul>

<h2>Compilación de assets con Vite</h2>
<p>
Vite compila los archivos JS y CSS definidos en <code>vite.config.js</code> hacia <code>public/build/</code>. Se utiliza <strong>Bootstrap</strong>, <strong>jQuery</strong> y <strong>Select2</strong>, junto con los archivos estáticos del tema en <code>public/assets/</code>.
</p>

<h2>Pruebas</h2>
<p>
Para ejecutar la suite de pruebas automatizadas (configurada con SQLite en memoria en <code>phpunit.xml</code>):
</p>
<pre><code>php artisan test</code></pre>
