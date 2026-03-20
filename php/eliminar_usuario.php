<?php
include("conexion.php");
$id = $_GET['id'];

if ($con->query("DELETE FROM USUARIOS WHERE id = $id")) {
    header("Location: ../index.php");
}
?>