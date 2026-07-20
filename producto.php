<?php
$idProducto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($idProducto === false || $idProducto === null || $idProducto <= 0) {
    $idProducto = "No válido";
}
?>

<!DOCTYPE html> 
<html lang="es">

<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalle del producto</title>

    <link rel="stylesheet" href="/actividad_htaccess/estilos.css">
</head>

<body class="pagina-producto"> 

    <main class="contenedor-producto">

        <section class="producto-panel">

            <p class="subtitulo">URL AMIGABLE EN FUNCIONAMIENTO</p>

            <h1>Detalle del producto</h1>

            <p class="descripcion-producto">
                Apache recibió una URL amigable y la transformó internamente
                en una solicitud hacia <strong>producto.php</strong>.
            </p>

            <div class="producto-demo">

                <div class="producto-icono">
                    📦
                </div>

                <div class="producto-informacion">

                    <span class="producto-etiqueta">Producto seleccionado</span>

                    <h2>
                        Producto número
                        <span><?php echo htmlspecialchars((string) $idProducto); ?></span>
                    </h2>

                    <p>
                        El identificador fue recibido correctamente mediante
                        la variable <code>$_GET['id']</code>.
                    </p>

                </div>

            </div>

            <div class="comparacion-url"> 

                <div class="url-bloque">
                    <span>URL tradicional</span>

                    <code>
                        producto.php?id=<?php echo htmlspecialchars((string) $idProducto); ?>
                    </code>
                </div>

                <div class="flecha-url">
                    →
                </div>

                <div class="url-bloque url-amigable">
                    <span>URL amigable</span>

                    <code>
                        producto/<?php echo htmlspecialchars((string) $idProducto); ?>
                    </code>
                </div>

            </div>

            <div class="explicacion-regla"> 

                <h3>¿Qué ocurrió?</h3>

                <p>
                    La regla definida en el archivo <code>.htaccess</code>
                    detectó el número incluido en la URL y lo envió
                    internamente al archivo <code>producto.php</code>.
                </p>

            </div>

            <div class="acciones-producto">

                <a href="/actividad_htaccess/" class="boton boton-principal">
                    Volver al inicio
                </a>

                <a href="/actividad_htaccess/producto/8" 
                   class="boton boton-secundario">
                    Probar producto 8 
                </a>

            </div>

        </section>

    </main>

</body>

</html> 