<?php
session_start();
if (!isset($_SESSION['cedula']) || $_SESSION['cedula'] != '1111') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú principal</title>
</head>
<body>
    <h2>Bienvenido, Administrador</h2>
    <a href="usuarios/listar.php"><button>Gestión de Usuarios</button></a>
    <a href="articulos/listar.php"><button>Gestión de Artículos</button></a>
    <a href="index.php"><button>Cerrar sesión</button></a>
</body>
</html>
