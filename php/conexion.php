<?php
$host = "sql201.infinityfree.com"; // De tu captura
$user = "if0_41195577";           // De tu captura
$pass = "papitas048";             // Tu contraseña
$db   = "if0_41195577_videotube";  // El nombre real que ya creaste

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Error de conexión: " . $con->connect_error);
}

// Esto corrige lo de "CategorÃa" en la base de datos
$con->set_charset("utf8mb4");
?>