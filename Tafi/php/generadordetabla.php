<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <link rel="stylesheet" href="../css/index.css">
</body>
</html>
<?php
//Aqui es donde se genera la tabla para todas las páginas donde yo quiera incorporarlas

$conexion = mysqli_connect("localhost","root","root","vinostafi") or die("Error en la conexion a la base de datos");

if(!$conexion) {    
    die("Error en la conexión a la base de datos: " . mysqli_connect_error());
}else{
    $sql = "SELECT * FROM vino";

    $result = mysqli_query($conexion, $sql);

    echo "<table border='1'>";
    echo "<tr><td>ID</td><td>Nombre</td><td>Denominacion</td><td><b>Bodega </td><td> Tipo de Uva </td><td> Cantidad</td></tr>";
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nombre'] . "</td>";
        echo "<td>" . $row['denominacion'] . "</td>";
        echo "<td>" . $row['bodega'] . "</td>";
        echo "<td>" . $row['variedad_uva'] . "</td>";
        if ($row["cantidad"] <5){
            echo "<td style='background-color: red;'>" . $row['cantidad'] . "</td>";
        }else if ($row["cantidad"] == 5){
            echo "<td style='background-color: orange;'>" . $row['cantidad'] . "</td>";
        }else{
            echo "<td>" . $row['cantidad'] . "</td>";
        }
        echo "</tr>";

    }
    echo "</table>";

}




?>