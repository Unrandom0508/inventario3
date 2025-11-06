<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = $_POST['cedula'];
    $nombre = $_POST['nombre'];
    $contrasena = $_POST['contrasena'];

    mysqli_query($conexion, "INSERT INTO usuarios VALUES ('$cedula', '$nombre', '$contrasena')");
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Agregar Usuario</title></head>
<body>
<h2>Agregar usuario</h2>
<form method="post">
    Cédula: <input type="text" name="cedula" required><br><br>
    Nombre: <input type="text" name="nombre" required><br><br>
    Contraseña: <input type="text" name="contrasena" required><br><br>
    <button type="submit">Guardar</button>
</form>
</body>
</html>
