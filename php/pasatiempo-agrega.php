<?php
include("conexion.php");

$titulo = $_POST['titulo'];
$categoria = $_POST['categoria'];
$link_externo = isset($_POST['link_externo']) ? trim($_POST['link_externo']) : "";
$ruta_final = "";

// 1. Prioridad: Link de YouTube
if (!empty($link_externo)) {
    if (strpos($link_externo, 'watch?v=') !== false) {
        $id = explode('v=', $link_externo)[1];
        $id = explode('&', $id)[0];
        $ruta_final = "https://www.youtube.com/embed/" . $id;
    } elseif (strpos($link_externo, 'youtu.be/') !== false) {
        $id = explode('youtu.be/', $link_externo)[1];
        $ruta_final = "https://www.youtube.com/embed/" . $id;
    } else {
        $ruta_final = $link_externo;
    }
} 
// 2. Opción: Archivo físico (Carpeta videos/)
elseif (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
    // Generamos un nombre único para evitar que se sobrescriban
    $nombre_limpio = time() . "_" . str_replace(' ', '_', $_FILES['video']['name']);
    $ruta_final = "videos/" . $nombre_limpio;
    
    // Lo movemos a la carpeta que ya tienes creada
    move_uploaded_file($_FILES['video']['tmp_name'], "../" . $ruta_final);
}

// 3. Guardar en la Base de Datos
if ($ruta_final != "") {
    $stmt = $con->prepare("INSERT INTO PASATIEMPO (titulo, ruta_video, categoria) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $ruta_final, $categoria);
    $stmt->execute();
}

header("Location: ../index.php");
?>