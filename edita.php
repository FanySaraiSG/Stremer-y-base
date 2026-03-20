<?php
include("php/conexion.php");

// Verificamos que venga un ID
if(!isset($_GET['id'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
$stmt = $con->prepare("SELECT * FROM PASATIEMPO WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$video = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Video</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #fafafa; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { color: #ff5e5e; }
        input, select, button { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { background: #ff5e5e; color: white; border: none; font-weight: bold; cursor: pointer; }
        label { font-size: 13px; color: #666; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Editar Video</h2>
        <form action="php/pasatiempo-edita.php" method="POST">
            <input type="hidden" name="id" value="<?= $video['id'] ?>">
            
            <label>Título</label>
            <input type="text" name="titulo" value="<?= htmlspecialchars($video['titulo']) ?>" required>
            
            <label>Ruta o Link de YouTube</label>
            <input type="text" name="ruta_video" value="<?= htmlspecialchars($video['ruta_video']) ?>" required>
            
            <label>Categoría</label>
            <select name="categoria">
                <option value="miedo" <?= $video['categoria']=='miedo'?'selected':'' ?>>Miedo</option>
                <option value="novela" <?= $video['categoria']=='novela'?'selected':'' ?>>Novela</option>
                <option value="comedia" <?= $video['categoria']=='comedia'?'selected':'' ?>>Comedia</option>
                <option value="musica" <?= $video['categoria']=='musica'?'selected':'' ?>>Música</option>
                <option value="podcast" <?= $video['categoria']=='podcast'?'selected':'' ?>>Podcast</option>
                <option value="comida" <?= $video['categoria']=='comida'?'selected':'' ?>>Comida</option>
            </select>
            
            <button type="submit">GUARDAR CAMBIOS</button>
            <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#888; text-decoration:none; font-size:14px;">Cancelar</a>
        </form>
    </div>
</body>
</html>