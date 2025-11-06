<?php
include("../conexion.php");

$id = $_GET['id'];
$resultado = mysqli_query($conexion, "SELECT * FROM articulos WHERE id=$id");
$articulo = mysqli_fetch_assoc($resultado);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $unidades = $_POST['unidades'];
    $tipo = $_POST['tipo'];
    $bodega = $_POST['bodega'];

    mysqli_query($conexion, "UPDATE articulos SET nombre='$nombre', unidades='$unidades', tipo='$tipo', bodega='$bodega' WHERE id=$id");
    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Editar Artículo</title></head>
<body>
<h2>Editar artículo</h2>
<form method="post">
    Nombre: <input type="text" name="nombre" value="<?= $articulo['nombre'] ?>"><br><br>
    Unidades: <input type="number" name="unidades" value="<?= $articulo['unidades'] ?>"><br><br>
    Tipo:
    <select name="tipo">
        <?php foreach(['PC','teclado','disco duro','mouse'] as $t): ?>
            <option <?= $t == $articulo['tipo'] ? 'selected' : '' ?>><?= $t ?></option>
        <?php endforeach; ?>
    </select><br><br>
    Bodega:
    <select name="bodega">
        <?php foreach(['norte','sur','oriente','occidente'] as $b): ?>
            <option <?= $b == $articulo['bodega'] ? 'selected' : '' ?>><?= $b ?></option>
        <?php endforeach; ?>
    </select><br><br>
    <button type="submit">Guardar cambios</button>
</form>
</body>
</html>
