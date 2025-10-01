<?php
// L1: Listar registros
$conexion = new mysqli("localhost", "root", "", "crud_db");
if ($conexion->connect_error) die("Error de conexión");
$result = $conexion->query("SELECT * FROM items");
?>
<!DOCTYPE html>
<html>
<head><title>Listar - CRUD</title></head>
<link rel="stylesheet" href="estilos.css">
<body>
    <h2>Lista de Registros (L1)</h2>
    <ul>
    <?php while($row = $result->fetch_assoc()): ?>
        <li>
            <?= htmlspecialchars($row['nombre']) ?>
            [<a href="actualizar.php?id=<?= $row['id'] ?>">Editar</a>]
            [<a href="eliminar.php?id=<?= $row['id'] ?>">Eliminar</a>]
        </li>
    <?php endwhile; ?>
    </ul>
    <p><a href="index.php" class="btn-home">← Volver al inicio</a></p>
    
</body>
</html>