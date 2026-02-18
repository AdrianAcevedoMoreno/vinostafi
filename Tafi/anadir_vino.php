<?php

$conexion = mysqli_connect("localhost","root","root","vinostafi") or die("Error en la conexion a la base de datos");

if ($conexion == true){
    $sql = "SELECT * FROM vino WHERE cantidad <=5";

    $result = mysqli_query($conexion, $sql);


    echo "<h1>AVISO DE POCO STOCK</h1>";

echo "<table border='1'>";

echo "<tr><td><b>Nombre</b></td><td><b>Denominacion</b></td><td><b>Bodega</b></td><td><b>Tipo de Uva</b></td><td><b>Cantidad</b></td></tr>";

while ($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>" . $row['nombre'] . "</td>";
    echo "<td>" . $row['denominacion'] . "</td>";
    echo "<td>" . $row['bodega'] . "</td>";
    echo "<td>" . $row['variedad_uva'] . "</td>";
    echo "<td>" . $row['cantidad'] . "</td>";
    echo "</tr>";
}

echo "</table>";



if(isset($_POST["anadir"])){
    $add_vino_sentence = 'INSERT INTO vino (nombre, denominacion, bodega, variedad_uva, cantidad) VALUES ("' . $_POST["vino"] . '", "' . $_POST["denominacion"] . '", "' . $_POST["bodega"] . '", "' . $_POST["uva"] . '", ' . $_POST["cantidad"] . ')';

    if(mysqli_query($conexion, $add_vino_sentence)){
        echo "Vino añadido correctamente";
    }else{
        echo "Error al añadir el vino: " . mysqli_error($conexion);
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

    <form action="anadir_vino.php" method="post">
        <label for="vino">Vino</label><br>
        <input type="text" id="vino" name="vino" required><br><br>

        <label for="denominacion">Denominacion</label><br>
        <input type="text" id="denominacion" name="denominacion" required><br><br>

        <label for="bodega">Bodega</label><br>
        <input type="text" id="bodega" name="bodega" required><br><br>

        <label for="uva">Uva</label><br>
        <input type="text" id="uva" name="uva" required><br><br>

        <label for = "cantidad">Cantidad</label><br>
        <input type="number" id="cantidad" name="cantidad" required pattern="[0-9]{3}"><br><br>

        <button type="submit" name="anadir">Añadir</button>
    </form>

    <br>

    <h1>Cambio de Paginas</h1>
    <button type="button" onclick="location.href='actualizar_vino.php'">Actualizar</button>
    <button type="button" onclick="location.href='eliminar_vino.php'">Eliminar</button>

</body>
</html>