<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = $_POST['cedula'];
    $contrasena = $_POST['contrasena'];

    $sql = "SELECT * FROM usuarios WHERE cedula='$cedula' AND contrasena='$contrasena'";
    $resultado = mysqli_query($conexion, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        $_SESSION['cedula'] = $cedula;

        if ($cedula == "1111" && $contrasena == "1234") {
            header("Location: menu.php"); // Menú del administrador
        } else {
            header("Location: articulos/listar.php"); // Usuario normal
        }
        exit();
    } else {
        $error = "Credenciales incorrectas.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventario</title>
</head>
<body>
    <h2>Inicio de Sesión</h2>
    <form method="post" action="">
        <label>Cédula:</label><br>
        <input type="text" name="cedula" required><br><br>
        <label>Contraseña:</label><br>
        <input type="password" name="contrasena" required><br><br>
        <button type="submit">Ingresar</button>
    </form>
    <p style="color:red;"><?php if(isset($error)) echo $error; ?></p>
</body>
</html>
