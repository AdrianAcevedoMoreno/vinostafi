<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Drop Wine</title>
</head>
<body>
    <link rel="stylesheet" href="../css/index.css">
</body>
</html>
<?php

require_once "generadordetabla.php";

if(isset($_POST['eliminar'])){
    $delete_vino_sentence = 'DELETE FROM vino WHERE nombre="' . $_POST["vino"] . '"';

    //Respondemo a JS usando json_encode para que sepa si se ha eliminado o no el vino
    //Esto es lo que el "fetch" de JS va a leer
    if ($delete_vino_sentence){
        echo json_encode(["status" => "ok"]);
    }else{
        echo json_encode(["status" => "error"]);
    }

    if(mysqli_query($conexion, $delete_vino_sentence)){
     echo "<table border='1'>";
     echo "<tr><td><b>Nombre</b></td><td><b>Denominacion</b></td><td><b>Bodega</b></td><td><b>Tipo de Uva</b></td><td><b>Cantidad</b></td></tr>";
            
     $result = mysqli_query($conexion, $sql);
        while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . $row['nombre'] . "</td>";
        echo "<td>" . $row['denominacion'] . "</td>";
        echo "<td>" . $row['bodega'] . "</td>";
        echo "<td>" . $row['variedad_uva'] . "</td>";
        echo "<td>" . $row['cantidad'] . "</td>";
        echo "</tr>";
        }
        echo "</table>";

    }else{
        echo "Error al eliminar el vino: " . mysqli_error($conexion);
    }

}

$conexion -> close();

require_once "formulario.php";

?>

