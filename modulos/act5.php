<div class="modulo-contenido">
    <h1>Punto 5: Tipos de Variables</h1>
    <div class="result">
        <?php
                // Definición de variables de diferentes tipos
        $variable_integer = 25;
        $variable_double = 3.1416;
        $variable_string = "Hola Mundo PHP!";
        $variable_boolean = true;

                // Impresión de las variables
        echo "<p><strong>Integer:</strong> " . $variable_integer . "</p>";
        echo "<p><strong>Double:</strong> " . $variable_double . "</p>";
        echo "<p><strong>String:</strong> " . $variable_string . "</p>";
                // Para boolean, true se muestra como 1, false como nada.
                // Usamos un condicional para que sea más claro.
        echo "<p><strong>Boolean:</strong> " . ($variable_boolean ? 'true' : 'false') . "</p>";
        ?>
    </div>
</div>
