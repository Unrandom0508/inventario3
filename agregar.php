<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $unidades = $_POST['unidades'];
    $tipo = $_POST['tipo'];
    $bodega = $_POST['bodega'];

    mysqli_query($conexion, "INSERT INTO articulos (nombre, unidades, tipo, bodega)
                             VALUES ('$nombre', '$unidades', '$tipo', '$bodega')");
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Agregar Artículo</title></head>
<body>
<h2>Agregar artículo</h2>
<form method="post">
    Nombre: <input type="text" name="nombre" required><br><br>
    Unidades: <input type="number" name="unidades" required><br><br>
    Tipo:
    <select name="tipo">
        <option>PC</option><option>teclado</option><option>disco duro</option><option>mouse</option>
    </select><br><br>
    Bodega:
    <select name="bodega">
        <option>norte</option><option>sur</option><option>oriente</option><option>occidente</option>
    </select><br><br>
    <button type="submit">Guardar</button>
</form>
</body>
</html>
