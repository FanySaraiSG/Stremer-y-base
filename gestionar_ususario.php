<?php
// Conexión a la base de datos
include("php/conexion.php");

// Obtener el ID de la URL
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = $con->query("SELECT * FROM USUARIOS WHERE id = $id");
    $user = $query->fetch_assoc();
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario - VideoTube</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 35px; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); width: 320px; }
        h1 { margin: 0; font-size: 26px; color: #333; }
        .cancel { color: #8a2be2; text-decoration: none; font-size: 13px; font-weight: bold; margin-bottom: 20px; display: inline-block; }
        label { display: block; margin-top: 20px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 12px; margin-top: 8px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btns { display: flex; gap: 10px; margin-top: 25px; }
        .btn-save { background: #28a745; color: white; border: none; padding: 12px; flex: 1; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .btn-delete { background: #dc3545; color: white; border: none; padding: 12px; flex: 1; border-radius: 8px; cursor: pointer; text-decoration: none; text-align: center; font-size: 13px; font-weight: bold; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>

<div class="card">
    <h1>Modificar</h1>
    <a href="index.php" class="cancel">← Cancelar</a>

    <form action="php/actualizar_usuario.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        
        <label>Nombre *</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($user['nombre']); ?>" required>

        <div class="btns">
            <button type="submit" class="btn-save">Guardar</button>
            <a href="php/eliminar_usuario.php?id=<?php echo $user['id']; ?>" class="btn-delete" onclick="return confirm('¿Seguro que quieres eliminar este usuario?')">Eliminar</a>
        </div>
    </form>
    <p style="font-size: 11px; color: #999; margin-top: 15px;">* Campo obligatorio</p>
</div>

</body>
</html>