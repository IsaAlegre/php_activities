<?php
// 1. Incluye el archivo de conexión
include('includes/conexion.php');
// 2. Llama a la función para establecer la conexión (el objeto de conexión se guarda en $con)
conectar();
// Nota: La función desconectar() debería llamarse al final del archivo si es necesario.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guía de Ejercicios PHP</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Guía de Ejercicios PHP</h1>
        <p>Paradigmas y Lenguajes de Programación III</p>
        <div class="menu">
            <h2>Ejercicios</h2>
            <ul>
               <?php
                // Consulta la tabla 'menu'
                // Seleccionamos 'nombre' (texto del link) y 'modulo' (parámetro de URL)
                $sql = mysqli_query($con, "SELECT nombre, modulo FROM menu ORDER BY id ASC");
                
                if (mysqli_num_rows($sql) > 0) 
                {
                    // Recorremos cada fila de la tabla
                    while ($r = mysqli_fetch_array($sql)) 
                    {
                        // Generamos el elemento de lista y el enlace
                        // El link apunta a index.php?modulo=NOMBRE_DEL_MODULO
                        echo '<li><a href="index.php?modulo=' . htmlspecialchars($r['modulo']) . '">' . htmlspecialchars($r['nombre']) . '</a></li>';
                    }
                } 
                else 
                {
                    echo '<li>Error: No se encontraron ejercicios en la base de datos.</li>';
                }
                ?>
            </ul>
        </div>
        <main>
            <?php
            // Lógica para cargar el contenido del ejercicio
            if(!empty($_GET['modulo']))
            {
                // Incluye el archivo desde la carpeta 'modulos/' (ej. modulos/ejercicio4.php)
                // Es crucial que esta carpeta y archivos existan.
                $modulo = basename($_GET['modulo']); // Seguridad básica
                $ruta_archivo = 'modulos/'.$modulo.'.php';

                if (file_exists($ruta_archivo)) {
                    include($ruta_archivo);
                } else {
                    echo "<h1>Módulo no encontrado: " . htmlspecialchars($modulo) . "</h1>";
                }
            }
            else
            {
                echo "<h1>Bienvenido a la Guía de PHP.</h1>
                      <p>Seleccione un ejercicio del menú para comenzar.</p>";
            }
            ?>
        </main>
        <footer>
            <p>Paradigmas y Lenguajes de Programación III</p>
        </footer>
    </div>
</body>
</html>

<?php
// Opcional: Desconectar la base de datos al finalizar la página
desconectar();
?>
