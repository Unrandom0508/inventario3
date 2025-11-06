<?php
include("../conexion.php");
$cedula = $_GET['cedula'];
$result = mysqli_query($conexion, "SELECT * FROM usuarios WHERE cedula='$cedula'");
$usuario = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $contrasena = $_POST['contrasena'];

    mysqli_query($conexion, "UPDATE usuarios SET nombre='$nombre', contrasena='$contrasena' WHERE cedula='$cedula'");
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Editar Usuario</title></head>
<body>
<h2>Editar usuario</h2>
<form method="post">
    Nombre: <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>"><br><br>
    Contraseña: <input type="text" name="contrasena" value="<?= $usuario['contrasena'] ?>"><br><br>
    <button type="submit">Guardar cambios</button>
</form>
</body>
</html>
