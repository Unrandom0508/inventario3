<?php
session_start();
if (!isset($_SESSION['cedula']) || $_SESSION['cedula'] != '1111') {
    header("Location: ../index.php");
    exit();
}

include("../conexion.php");
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Usuarios</title></head>
<body>
<h2>Usuarios registrados</h2>
<a href="agregar.php">Agregar usuario</a> | <a href="../menu.php">Volver</a>
<table border="1" cellpadding="5">
    <tr><th>Cédula</th><th>Nombre</th><th>Contraseña</th><th>Acciones</th></tr>
    <?php while($u = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?= $u['cedula'] ?></td>
        <td><?= $u['nombre'] ?></td>
        <td><?= $u['contrasena'] ?></td>
        <td><a href="editar.php?cedula=<?= $u['cedula'] ?>">Editar</a></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>
