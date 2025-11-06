<form method="post" action="">
    ingrese su nombre: <input type="text" name="nombre_usuario" required> <br>
    Ingrese su edad: <input type="number" name="edad_usuario" required min="0"> <br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre = $_POST['nombre_usuario'];
    $edad = $_POST['edad_usuario'];

    echo "El nombre ingresado es: {$_REQUEST['nombre_usuario']} <br>";
    echo "La edad ingresada es: {$_REQUEST['edad_usuario']} años. <br>";

    if ($edad >= 18){
        echo "<strong> {$nombre} es mayor de edad.</strong>";
    }else{
        echo "<strong> {$nombre} es menor de edad.</strong>";
    }

}

?>1