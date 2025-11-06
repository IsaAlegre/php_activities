<div class="modulo-contenido">
    <h1>Punto 7: Estructura Condicional (if)</h1>
    <div class="result">
        <?php
                // Generar un valor aleatorio entre 1 y 3
            $valor = rand(1, 3);

            echo "<p>El número generado es: <strong>$valor</strong></p>";

                // Imprimir el nombre del número en castellano
            if ($valor == 1) {
                echo "<p>El número en castellano es: <strong>uno</strong>.</p>";
            } elseif ($valor == 2) {
                echo "<p>El número en castellano es: <strong>dos</strong>.</p>";
            } else {
                echo "<p>El número en castellano es: <strong>tres</strong>.</p>";
            }
        ?>
    </div>
</div>

