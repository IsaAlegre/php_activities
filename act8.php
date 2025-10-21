<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto 8 - Estructuras Repetitivas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Punto 8: Estructuras Repetitivas</h1>

        <div class="loop-section">
            <h2>Tabla del 2 con <code>for</code></h2>
            <div class="result">
                <?php
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<p>2 x $i = " . (2 * $i) . "</p>";
                    }
                ?>
            </div>
        </div>

        <div class="loop-section">
            <h2>Tabla del 2 con <code>while</code></h2>
            <div class="result">
                <?php
                    $j = 1;
                    while ($j <= 10) {
                        echo "<p>2 x $j = " . (2 * $j) . "</p>";
                        $j++;
                    }
                ?>
            </div>
        </div>

        <div class="loop-section">
            <h2>Tabla del 2 con <code>do/while</code></h2>
            <div class="result">
                <?php
                    $k = 1;
                    do {
                        echo "<p>2 x $k = " . (2 * $k) . "</p>";
                        $k++;
                    } while ($k <= 10);
                ?>
            </div>
        </div>

        <a href="index.php" class="back-link">Volver al Menú</a>
    </div>
</body>
</html>
