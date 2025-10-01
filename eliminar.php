<?php
// E1: Eliminar registro
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $conexion = new mysqli("localhost", "root", "", "crud_db");
    $conexion->query("DELETE FROM items WHERE id = $id");
}
header("Location: listar.php");
exit;
?>