<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 6 - Variables String</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Punto 6: Variables de tipo String</h1>
        <div class="result">
            <?php
                // Definición de tres variables enteras
                $cantidad_productos = 5;
                $precio_unitario = 150;
                $total_compra = $cantidad_productos * $precio_unitario;

                // Definición del string que incorpora las variables
                $mensaje = "Se compraron $cantidad_productos productos a un precio de $$precio_unitario cada uno. El total de la compra es de $$total_compra.";

                // Impresión del string
                echo "<p>$mensaje</p>";
            ?>
        </div>
        <a href="index.php" class="back-link">Volver al Menú</a>
    </div>
</body>
</html>
