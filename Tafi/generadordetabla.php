<?php
//Aqui es donde se genera la tabla para todas las páginas donde yo quiera incorporarlas

$conexion = mysqli_connect("localhost","root","root","vinostafi") or die("Error en la conexion a la base de datos");

if(!$conexion) {    
    die("Error en la conexión a la base de datos: " . mysqli_connect_error());
}else{
    $sql = "SELECT * FROM vino";

    $result = mysqli_query($conexion, $sql);

    echo "<h1>Listado de vinos</h1>";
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


?>