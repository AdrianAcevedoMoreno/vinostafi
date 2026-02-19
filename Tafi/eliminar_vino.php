<?php

$conexion = mysqli_connect("localhost","root","root","vinostafi") or die("Error en la conexion a la base de datos");

//Recibo el ID que me manda JS para eliminar el vino que se corresponde con ese ID
$id = $_GET["id"];

if ($conexion == true){
    $sql = "SELECT * FROM vino";

    $result = mysqli_query($conexion, $sql);



echo "<table border='1'>";

echo "<tr><td><b>Nombre</b></td><td><b>Denominacion</b></td><td><b>Bodega</b></td><td><b>Tipo de Uva</b></td><td><b>Cantidad</b></td></tr>";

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

}else{
    echo "Error en la conexión a la base de datos";
}
$conexion -> close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>

    <form action="#" method="post">
        <label for="vino">Vino</label><br>
        <input type="text" id="vino" name="vino" required><br><br>

        <label for="denominacion">Denominacion</label><br>
        <input type="text" id="denominacion" name="denominacion" ><br><br>

        <label for="bodega">Bodega</label><br>
        <input type="text" id="bodega" name="bodega" ><br><br>

        <label for="uva">Uva</label><br>
        <input type="text" id="uva" name="uva" ><br><br>

        <label for = "cantidad">Cantidad</label><br>
        <input type="number" id="cantidad" name="cantidad" ><br><br>

        <button type="submit" name="eliminar">Eliminar</button>
    </form>

    <br>

    <h1>Cambio de paginas</h1>

    <button type="button" onclick="location.href='anadir_vino.php'">Añadir</button>
    <button type="button" onclick="location.href='actualizar_vino.php'">Actualizar</button>
</body>
</html>

