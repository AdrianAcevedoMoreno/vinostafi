<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <br>
    
    <br>
    
    <button type="button" onclick="location.href='anadir_vino.php'">Añadir</button>
    <button type="button" onclick="location.href='actualizar_vino.php'">Actualizar</button>
    <button type="button" onclick="location.href='eliminar_vino.php'">Eliminar</button>
</body>
</html>



<?php
//REGISTRO DE VINOS DEL RESTAURANTE PARRILLA ASADOR TAFI 

$conexion = mysqli_connect("localhost","root","root","vinostafi") or die("Error en la conexion a la base de datos");

//Nombre en variable de la sentencia
$sql = "SELECT * FROM vino";

//ahora tengo que ejecutarla poniendo la conexion y el nombre de la sentencia que le he puesto con la variable 
$result = mysqli_query($conexion, $sql);


//CON ESTO DE AQUI LO UNICO QUE HAGO ES COMPROBAR QUE LA SENTENCIA SE EJECUTA BIEN, DE TODAS FORMAS HAY QUE AJUSTARLA
echo "<h1>Listado de vinos</h1>";
echo "<table border='1'>";

echo "<b><tr><td>ID</td><td>Nombre</td><td>Denominacion</td><td>Bodega</td><td>Tipo de Uva</td><td>Cantidad</td></tr></b>";


while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row["id"] . "</td>";
    echo "<td>" . $row["nombre"] . "</td>";
    echo "<td>" . $row["denominacion"] . "</td>";
    echo "<td>" . $row["bodega"] . "</td>";
    echo "<td>" . $row["variedad_uva"] . "</td>";
    echo "<td>" . $row["cantidad"] . "</td>";
    echo "</tr>";

    }

    echo "</table>";





//para cerrar la conexion a la base de datos hay que hacer lo sisguiente
$conexion -> close();
?>

