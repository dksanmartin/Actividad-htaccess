<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8"> 

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Apache Secure Lab</title>

    <link rel="stylesheet"
          href="/actividad_htaccess/estilos.css"> 
</head>

<body>

    <div class="fondo-luces"></div>

    <header class="encabezado">

        <nav class="navegacion">

            <div class="logo">
                <span class="logo-icono">&lt;/&gt;</span>
                Apache Secure Lab
            </div>

            <div class="estado-servidor">
                <span class="punto-activo"></span>
                Servidor Apache activo
            </div>

        </nav>

        <section class="portada">

            <p class="etiqueta">
                DESARROLLO WEB · XAMPP · APACHE
            </p>

            <h1 class="titulo-principal">
                Configuración Segura del
                <span>Servidor Apache</span>
            </h1>

            <p class="descripcion-principal">
                Proyecto práctico para demostrar redirecciones,
                seguridad, personalización de errores y reescritura
                de URLs mediante el archivo
                <strong>.htaccess</strong>.
            </p>

            <div class="acciones-portada">

                <a href="#investigacion"
                   class="boton boton-principal">
                    Ver investigación
                </a>

                <a href="#pruebas"
                   class="boton boton-secundario">
                    Ver configuraciones
                </a>

            </div>

        </section>

    </header>

    <main>

        <!-- INVESTIGACIÓN INICIAL -->

        <section class="seccion-explicacion"
                 id="investigacion">

            <div class="contenedor-explicacion">

                <p class="subtitulo">
                    INVESTIGACIÓN INICIAL
                </p>

                <h2>
                    ¿Qué es el archivo .htaccess?
                </h2>

                <p class="texto-explicacion">

                    El archivo <strong>.htaccess</strong>, cuyo nombre
                    proviene de Hypertext Access, es un archivo de
                    configuración utilizado por el servidor web Apache.
                    Permite modificar el comportamiento de un sitio web
                    sin necesidad de cambiar directamente la configuración
                    principal del servidor.

                </p>

                <p class="texto-explicacion">

                    Las reglas escritas en este archivo se aplican al
                    directorio donde se encuentra y, normalmente, también
                    a sus subdirectorios. Por esta razón, resulta útil para
                    controlar configuraciones específicas de un proyecto
                    sin afectar a otros sitios alojados en el mismo servidor.

                </p>

                <p class="texto-explicacion">

                    Entre sus usos más importantes se encuentran la
                    redirección automática de páginas, la protección de
                    directorios mediante usuario y contraseña, la
                    personalización de errores y la reescritura de
                    direcciones URL mediante el módulo
                    <strong>mod_rewrite</strong>. Estas funciones ayudan
                    a mejorar la seguridad, la organización y la experiencia
                    de navegación de los usuarios.

                </p>

                <h3 class="titulo-ejemplos">
                    Ejemplos prácticos de uso
                </h3>

                <div class="contenedor-ejemplos">

                    <article class="ejemplo">

                        <div class="icono-ejemplo">
                            🌐
                        </div>

                        <h4>
                            Redirección HTTPS
                        </h4>

                        <p>
                            Envía automáticamente las solicitudes realizadas
                            mediante HTTP hacia una conexión HTTPS.
                        </p>

                    </article>

                    <article class="ejemplo">

                        <div class="icono-ejemplo">
                            🔐
                        </div>

                        <h4>
                            Protección de carpetas
                        </h4>

                        <p>
                            Restringe el acceso mediante usuario y contraseña
                            utilizando los archivos
                            <strong>.htaccess</strong> y
                            <strong>.htpasswd</strong>.
                        </p>

                    </article>

                    <article class="ejemplo">

                        <div class="icono-ejemplo">
                            ⚠️
                        </div>

                        <h4>
                            Error 404 personalizado
                        </h4>

                        <p>
                            Sustituye el mensaje predeterminado de Apache por
                            una página diseñada para orientar al usuario.
                        </p>

                    </article>

                    <article class="ejemplo">

                        <div class="icono-ejemplo">
                            🔗
                        </div>

                        <h4>
                            URL amigable
                        </h4>

                        <p>
                            Transforma una dirección como
                            <code>producto.php?id=3</code>
                            en una URL más clara como
                            <code>producto/3</code>.
                        </p>

                    </article>

                </div>

            </div>

        </section>

        <!-- CONFIGURACIONES IMPLEMENTADAS -->

        <section class="seccion-informacion">

            <div class="encabezado-seccion">

                <p class="subtitulo">
                    LABORATORIO DE PRUEBAS
                </p>

                <h2>
                    Configuraciones implementadas
                </h2>

                <p>
                    Cada opción permite comprobar una funcionalidad
                    diferente del servidor Apache mediante reglas
                    definidas en el archivo
                    <code>.htaccess</code>.
                </p>

            </div>

            <div class="tarjetas"
                 id="pruebas">

                <!-- URL AMIGABLE -->

                <article class="tarjeta">

                    <div class="numero-tarjeta">
                        01
                    </div>

                    <div class="icono-tarjeta">
                        🔗
                    </div>

                    <h3>
                        URL amigable
                    </h3>

                    <p>
                        Convierte una dirección tradicional con parámetros
                        en una URL limpia, ordenada y fácil de recordar.
                    </p>

                    <div class="ejemplo-url">
                        producto.php?id=3
                        <span>→</span>
                        producto/3
                    </div>

                    <a href="/actividad_htaccess/producto/3"
                       class="enlace-tarjeta">

                        Ejecutar prueba
                        <span>→</span>

                    </a>

                </article>

                <!-- CARPETA PROTEGIDA -->

                <article class="tarjeta">

                    <div class="numero-tarjeta">
                        02
                    </div>

                    <div class="icono-tarjeta">
                        🔐
                    </div>

                    <h3>
                        Carpeta protegida
                    </h3>

                    <p>
                        Restringe el acceso a una zona privada mediante
                        autenticación con nombre de usuario y contraseña.
                    </p>

                    <div class="etiqueta-seguridad">
                        Seguridad básica activada
                    </div>

                    <a href="/actividad_htaccess/privado/"
                       class="enlace-tarjeta">

                        Acceder a zona privada
                        <span>→</span>

                    </a>

                </article>

                <!-- ERROR 404 -->

                <article class="tarjeta">

                    <div class="numero-tarjeta">
                        03
                    </div>

                    <div class="icono-tarjeta">
                        ⚠️
                    </div>

                    <h3>
                        Error 404 personalizado
                    </h3>

                    <p>
                        Reemplaza el mensaje predeterminado del servidor
                        por una página visual y comprensible para el usuario.
                    </p>

                    <div class="codigo-error">
                        HTTP 404 · Página no encontrada
                    </div>

                    <a href="/actividad_htaccess/pagina-no-existe"
                       class="enlace-tarjeta enlace-error">

                        Simular error 404
                        <span>→</span>

                    </a>

                </article>

                <!-- CONEXIÓN HTTPS -->

                <article class="tarjeta">

                    <div class="numero-tarjeta">
                        04
                    </div>

                    <div class="icono-tarjeta">
                        🛡️
                    </div>

                    <h3>
                        Conexión HTTPS
                    </h3>

                    <p>
                        Redirecciona automáticamente las solicitudes HTTP
                        hacia una conexión segura utilizando HTTPS.
                    </p>

                    <div class="ejemplo-url">
                        http://localhost/actividad_htaccess/
                        <span>→</span>
                        https://localhost:1443/actividad_htaccess/
                    </div>

                    <div class="etiqueta-seguridad">
                        Redirección permanente 301
                    </div>

                    <a href="https://localhost:1443/actividad_htaccess/"
                       class="enlace-tarjeta">

                        Comprobar HTTPS
                        <span>→</span>

                    </a>

                </article>

            </div>

        </section>

        <!-- TECNOLOGÍAS -->

        <section class="seccion-tecnologias">

            <div class="contenido-tecnologias">

                <div>

                    <p class="subtitulo">
                        TECNOLOGÍAS UTILIZADAS
                    </p>

                    <h2>
                        Servidor configurado para la práctica
                    </h2>

                    <p>
                        El proyecto se ejecuta en un entorno local con XAMPP.
                        Apache procesa las reglas de seguridad, redirección,
                        control de errores y reescritura configuradas para
                        cada prueba.
                    </p>

                </div>

                <div class="lista-tecnologias">

                    <span>Apache</span>
                    <span>XAMPP</span>
                    <span>PHP</span>
                    <span>HTML5</span>
                    <span>CSS3</span>
                    <span>.htaccess</span>

                </div>

            </div>

        </section>

    </main>

    <footer class="pie-pagina">

        <div>

            <strong>
                Apache Secure Lab
            </strong>

            <p>
                Actividad práctica de Desarrollo Web
            </p>

        </div>

        <p>
            Configuración del servidor mediante
            <span>.htaccess</span>
        </p>

    </footer>

</body>

</html> 