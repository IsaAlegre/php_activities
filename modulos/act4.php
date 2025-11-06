<div class="modulo-contenido">
    <h1>Punto 4: Número Aleatorio</h1>
    <div class="result">
        <?php
            // Generar un número aleatorio entre 1 y 100
            $num = rand(1, 100);

            // Mostrar el número generado
            echo "<p>El número aleatorio generado es: <strong>$num</strong></p>";

            // Comparar el número y mostrar el mensaje correspondiente
            if ($num <= 50) {
                echo "<p>El número es menor o igual a 50.</p>";
            } else {
                echo "<p>El número es mayor a 50.</p>";
            }
        ?>
    </div>
    </div>