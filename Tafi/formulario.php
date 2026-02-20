<?php
$pagina_actual = basename($_SERVER['PHP_SELF']);

if ($pagina_actual == 'eliminar_vino.php') {    
?> 
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <h1>Eliminar Vino</h1>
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

<?php
} else if ($pagina_actual == 'anadir_vino.php') {
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body>
    <h1>Añadir Vino</h1>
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

<?php
}
?>

