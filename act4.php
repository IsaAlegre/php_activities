<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 4 - Número Aleatorio</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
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
        <a href="index.php" class="back-link">Volver al Menú</a>
    </div>
</body>
</html>
