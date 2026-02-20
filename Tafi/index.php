<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vinos Tafí</title>
    
    <link rel="icon" type="image/png" href="img/logonegro.png">
</head>
<body>

<h1>TAFI'S WINE</h1>    
    
    <link rel="stylesheet" href="css/index.css">
    <div id="Tablas">
        <?php include "php/generadordetabla.php"; ?>
    </div>

    <button type="button" onclick="location.href='php/anadir_vino.php'">Add</button>
    <button type="button" onclick="location.href='php/actualizar_vino.php'">Update</button>
    <button type="button" onclick="location.href='php/eliminar_vino.php'">Delete</button>

</body>

</html>