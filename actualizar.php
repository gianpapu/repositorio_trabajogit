<?php
// A1: Actualizar registro
$conexion = new mysqli("localhost", "root", "", "crud_db");

if ($_POST) {
    $id = (int)$_POST['id'];
    $nombre = $_POST['nombre'] ?? '';
    if (!empty($nombre)) {
        $nombre = $conexion->real_escape_string($nombre);
        $conexion->query("UPDATE items SET nombre='$nombre' WHERE id=$id");
        header("Location: listar.php");
        exit;
    }
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = null;
if ($id) {
    $result = $conexion->query("SELECT * FROM items WHERE id=$id");
    $item = $result->fetch_assoc();
}
if (!$item) die("Registro no encontrado.");
?>
<!DOCTYPE html>
<html>
<head><title>Actualizar - CRUD</title></head>
<link rel="stylesheet" href="estilos.css">
<body>
    <h2>Actualizar Registro (A1)</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($item['nombre']) ?>" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
    <p><a href="index.php" class="btn-home">← Volver al inicio</a></p>
</body>
</html>