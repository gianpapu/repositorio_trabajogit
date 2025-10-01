<?php
// I1: Insertar registro
if ($_POST) {
    $nombre = $_POST['nombre'] ?? '';
    if (!empty($nombre)) {
        $conexion = new mysqli("localhost", "root", "", "crud_db");
        $nombre = $conexion->real_escape_string($nombre);
        $conexion->query("INSERT INTO items (nombre) VALUES ('$nombre')");
        header("Location: listar.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Insertar - CRUD</title></head>
<link rel="stylesheet" href="estilos.css">
<body>
    <h2>Insertar Nuevo Registro (I1)</h2>
    <form method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>
        <button type="submit">Guardar</button>
    </form>
    <p><a href="index.php" class="btn-home">← Volver al inicio</a></p>
</body>
</html>