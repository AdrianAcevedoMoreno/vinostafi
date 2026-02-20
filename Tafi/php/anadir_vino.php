<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Wine</title>
</head>
<body>
    <link rel="stylesheet" href="../css/index.css">


<?php
//tabla personalizada para la pagina anadir_vino, para mostrar los vinos con menos existencias, para que el usuario sepa cuales son los vinos que hay que reponer
$conexion = mysqli_connect("localhost", "root", "root", "vinostafi") or die("Error en la conexion a la base de datos");

if (!$conexion) {
    die("Error en la conexión a la base de datos: " . mysqli_connect_error());
} else {
    $sql = "SELECT * FROM vino WHERE cantidad < 5";
    $result = mysqli_query($conexion, $sql);

    echo "<h1>Vinos en extinción</h1>";
    echo "<table border='1'>";
    echo "<b><tr><td><b>ID</b></td><td><b>Nombre</b></td><td><b>Denominacion</b></td><td><b>Bodega</b></td><td><b>Tipo de Uva</b></td><td><b>Cantidad</b></td></tr></b>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nombre'] . "</td>";
        echo "<td>" . $row['denominacion'] . "</td>";
        echo "<td>" . $row['bodega'] . "</td>";
        echo "<td>" . $row['variedad_uva'] . "</td>";
        echo "<td>" . $row['cantidad'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}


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


</body>
</html>