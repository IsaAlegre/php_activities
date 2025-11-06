
<div class="modulo-contenido">
    <h1>Punto 6: Variables de tipo String</h1>
    <div class="result">
        <?php
        $cantidad_productos = 5;
        $precio_unitario = 150;
        $total_compra = $cantidad_productos * $precio_unitario;

                // Definición del string que incorpora las variables
        $mensaje = "Se compraron $cantidad_productos productos a un precio de $$precio_unitario cada uno. El total de la compra es de $$total_compra.";

                // Impresión del string
        echo "<p>$mensaje</p>";
        ?>
    </div>
</div>
