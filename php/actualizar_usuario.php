<?php
include("conexion.php");
$id = $_POST['id'];
$nombre = $_POST['nombre'];

$sql = "UPDATE USUARIOS SET nombre = '$nombre' WHERE id = $id";
if ($con->query($sql)) {
    echo "<script>alert('Datos actualizados'); window.location='../index.php';</script>";
}
?>
