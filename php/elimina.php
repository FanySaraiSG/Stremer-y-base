<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. Buscamos la ruta del video para borrar el archivo físico
    $stmt_select = $con->prepare("SELECT ruta_video FROM PASATIEMPO WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $resultado = $stmt_select->get_result();
    $fila = $resultado->fetch_assoc();

    if ($fila) {
        $ruta = "../" . $fila['ruta_video'];
        // Si es un archivo local (no YouTube) y existe, lo borramos
        if (file_exists($ruta) && strpos($ruta, 'youtube.com') === false && strpos($ruta, 'embed') === false) {
            unlink($ruta);
        }
    }

    // 2. Borramos de la base de datos
    $stmt_delete = $con->prepare("DELETE FROM PASATIEMPO WHERE id = ?");
    $stmt_delete->bind_param("i", $id);
    $stmt_delete->execute();
}

header("Location: ../index.php");
?>