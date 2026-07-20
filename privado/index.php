<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8"> 

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Zona privada</title>

    <link rel="stylesheet"
          href="/actividad_htaccess/estilos.css">
</head>

<body class="pagina-producto">

    <main class="contenedor-producto">

        <section class="producto-panel">

            <p class="subtitulo">
                ACCESO AUTORIZADO
            </p>

            <h1>Zona privada protegida</h1>

            <p class="descripcion-producto">
                Ha ingresado correctamente mediante la autenticación
                configurada con los archivos
                <strong>.htaccess</strong> y
                <strong>.htpasswd</strong>.
            </p>

            <div class="producto-demo">

                <div class="producto-icono">
                    🔐
                </div>

                <div class="producto-informacion">

                    <span class="producto-etiqueta">
                        SEGURIDAD DE APACHE
                    </span>

                    <h2>
                        Acceso concedido
                    </h2>

                    <p>
                        Esta información solo puede ser visualizada después
                        de ingresar un usuario y una contraseña válidos.
                    </p>

                </div>

            </div>

            <div class="explicacion-regla">

                <h3>¿Cómo funciona?</h3>

                <p>
                    El archivo <code>.htaccess</code> solicita las
                    credenciales y Apache las compara con los datos
                    cifrados almacenados en el archivo
                    <code>.htpasswd</code>.
                </p>

            </div>

            <a href="/actividad_htaccess/"
               class="boton boton-principal">

                Volver a la página principal

            </a>

        </section>

    </main>

</body>

</html> 