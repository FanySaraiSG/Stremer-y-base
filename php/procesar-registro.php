<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos los datos para evitar errores
    $nombre = mysqli_real_escape_string($con, $_POST['nombre']);
    $correo = mysqli_real_escape_string($con, $_POST['correo']);
    $pass_raw = $_POST['password'];

    // Encriptamos la contraseña (Seguridad)
    $pass_hash = password_hash($pass_raw, PASSWORD_BCRYPT);

    // 1. Verificar si el correo ya existe
    $sql_check = "SELECT id FROM USUARIOS WHERE correo = '$correo'";
    $resultado = mysqli_query($con, $sql_check);

    if (mysqli_num_rows($resultado) > 0) {
        echo "<script>alert('Este correo ya está registrado.'); window.history.back();</script>";
    } else {
        // 2. Insertar en la base de datos
        $sql_insert = "INSERT INTO USUARIOS (nombre, correo, password) VALUES ('$nombre', '$correo', '$pass_hash')";
        
        if (mysqli_query($con, $sql_insert)) {
            echo "<script>alert('¡Usuario registrado con éxito!'); window.location='../index.php';</script>";
        } else {
            echo "Error: " . mysqli_error($con);
        }
    }
}
?>