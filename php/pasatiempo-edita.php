<?php
include("conexion.php");

$id = $_POST['id'];
$titulo = $_POST['titulo'];
$categoria = $_POST['categoria'];
$ruta_video = $_POST['ruta_video'];

// Si el usuario pega un link de YouTube normal, lo convertimos a embed
if (strpos($ruta_video, 'watch?v=') !== false) {
    $ruta_video = str_replace("watch?v=", "embed/", $ruta_video);
}

$stmt = $con->prepare("UPDATE PASATIEMPO SET titulo = ?, ruta_video = ?, categoria = ? WHERE id = ?");
$stmt->bind_param("sssi", $titulo, $ruta_video, $categoria, $id);

if ($stmt->execute()) {
    header("Location: ../index.php");
} else {
    echo "Error al actualizar: " . $con->error;
}
?>