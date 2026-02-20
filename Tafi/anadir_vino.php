<?php

require_once "generadordetabla.php";



if(isset($_POST["anadir"])){
    $add_vino_sentence = 'INSERT INTO vino (nombre, denominacion, bodega, variedad_uva, cantidad) VALUES ("' . $_POST["vino"] . '", "' . $_POST["denominacion"] . '", "' . $_POST["bodega"] . '", "' . $_POST["uva"] . '", ' . $_POST["cantidad"] . ')';

    if(mysqli_query($conexion, $add_vino_sentence)){
        echo "Vino añadido correctamente";
    }else{
        echo "Error al añadir el vino: " . mysqli_error($conexion);
    }
}
$conexion -> close();
require_once "formulario.php";
?>


