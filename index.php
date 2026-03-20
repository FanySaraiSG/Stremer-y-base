<?php 
include("php/conexion.php"); 

// 1. Lógica de Filtro de Categoría
$cat_filtro = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// 2. Lógica de "Sesión" (Bienvenida al hacer clic en usuario)
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
$nombre_usuario_activo = "";

if ($user_id != '') {
    $res_u = $con->query("SELECT nombre FROM USUARIOS WHERE id = '$user_id'");
    if ($user_row = $res_u->fetch_assoc()) {
        $nombre_usuario_activo = $user_row['nombre'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VideoTube - Principal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff5e5e; --bg: #f0f2f5; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: var(--bg); }

        /* NAV SUPERIOR ORIGINAL */
        nav { 
            background: white; padding: 15px 5%; display: flex; 
            justify-content: space-between; align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; 
        }
        .logo { font-size: 24px; font-weight: bold; color: var(--primary); text-decoration: none; }
        .btn-subir { 
            background: var(--primary); color: white; padding: 10px 20px; 
            border-radius: 8px; text-decoration: none; font-weight: bold; 
        }

        .wrapper { display: flex; min-height: calc(100vh - 70px); }

        /* BARRA LATERAL (USUARIOS / BIENVENIDA) */
        .sidebar { width: 280px; background: white; border-right: 1px solid #ddd; padding: 20px; flex-shrink: 0; }
        .sidebar h2 { font-size: 14px; color: #888; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; text-transform: uppercase; }
        
        .welcome-box { background: #fff5f5; border: 2px solid var(--primary); padding: 20px; border-radius: 12px; text-align: center; }
        .welcome-box h3 { margin: 0; font-size: 16px; color: #333; }
        .welcome-box p { color: var(--primary); font-weight: bold; margin: 10px 0 20px 0; font-size: 18px; }
        .btn-salir { display: inline-block; background: #333; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; font-size: 13px; }

        .user-item { display: block; padding: 12px; color: #444; text-decoration: none; border-bottom: 1px solid #f9f9f9; font-size: 15px; }
        .user-item:hover { color: var(--primary); background: #fffafa; }

        /* CONTENIDO PRINCIPAL */
        .main-content { flex: 1; padding: 25px; }

        /* CATEGORÍAS (RECUPERADAS) */
        .categories { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
        .cat-link { 
            padding: 8px 18px; background: white; border-radius: 20px; 
            text-decoration: none; color: #666; font-size: 14px; border: 1px solid #ddd; 
        }
        .cat-link.active, .cat-link:hover { background: var(--primary); color: white; border-color: var(--primary); }

        .video-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo"><i class="fa-solid fa-circle-play"></i> VideoTube</a>
    <a href="agrega.html" class="btn-subir"><i class="fa-solid fa-cloud-arrow-up"></i> Subir Video</a>
</nav>

<div class="wrapper">
    <aside class="sidebar">
        <?php if ($nombre_usuario_activo != ""): ?>
            <div class="welcome-box">
                <h3>Bienvenido</h3>
                <p><?php echo htmlspecialchars($nombre_usuario_activo); ?></p>
                <a href="index.php" class="btn-salir"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
            </div>
        <?php else: ?>
            <h2>Usuarios Registrados</h2>
            <a href="registro.php" style="display:block; text-align:center; color:var(--primary); text-decoration:none; font-weight:bold; margin-bottom:15px; font-size:13px;">+ REGISTRAR NUEVO</a>
            <?php
            $res = $con->query("SELECT id, nombre FROM USUARIOS ORDER BY nombre ASC");
            while($u = $res->fetch_assoc()) {
                // Conservamos el filtro de categoría si existe al hacer clic en el usuario
                $url_user = "index.php?user_id=".$u['id'].($cat_filtro != '' ? "&categoria=".$cat_filtro : "");
                echo '<a href="'.$url_user.'" class="user-item"><i class="fa-regular fa-circle-user"></i> '.$u['nombre'].'</a>';
            }
            ?>
        <?php endif; ?>
    </aside>

    <main class="main-content">
        <div class="categories">
            <?php 
            // Mantener el user_id en los links de categoría para que no se "cierre la sesión" al filtrar
            $query_user = ($user_id != '') ? "&user_id=".$user_id : ""; 
            ?>
            <a href="index.php?<?= $query_user ?>" class="cat-link <?= $cat_filtro == '' ? 'active' : '' ?>">Todos</a>
            <a href="index.php?categoria=miedo<?= $query_user ?>" class="cat-link <?= $cat_filtro == 'miedo' ? 'active' : '' ?>">Miedo</a>
            <a href="index.php?categoria=novela<?= $query_user ?>" class="cat-link <?= $cat_filtro == 'novela' ? 'active' : '' ?>">Novelas</a>
            <a href="index.php?categoria=comedia<?= $query_user ?>" class="cat-link <?= $cat_filtro == 'comedia' ? 'active' : '' ?>">Comedia</a>
            <a href="index.php?categoria=musica<?= $query_user ?>" class="cat-link <?= $cat_filtro == 'musica' ? 'active' : '' ?>">Música</a>
        </div>

        <div class="video-grid">
            <?php 
            // Carga los videos filtrados
            include("php/pasatiempo-vista-index.php"); 
            ?>
        </div>
    </main>
</div>

</body>
</html>