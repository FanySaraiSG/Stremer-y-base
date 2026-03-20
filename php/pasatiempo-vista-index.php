<?php
// Usamos la lógica de filtrado por categoría que ya tienes
if ($cat_filtro != '') {
    $sql = "SELECT * FROM PASATIEMPO WHERE categoria = '$cat_filtro' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM PASATIEMPO ORDER BY id DESC";
}

$resultado = $con->query($sql);

if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {
        $ruta = $row['ruta_video'];
        $titulo = htmlspecialchars($row['titulo']);

        echo '<div class="movie-card">';
        
        // Detectar si es YouTube o Archivo Local
        if (strpos($ruta, 'http') !== false) {
            echo '<iframe width="100%" height="180" src="'.$ruta.'" frameborder="0" allowfullscreen style="aspect-ratio: 16/9; background: #000; border-radius: 8px 8px 0 0;"></iframe>';
        } else {
            echo '<video controls style="width:100%; aspect-ratio:16/9; background:black; border-radius: 8px 8px 0 0;">
                    <source src="'.$ruta.'" type="video/mp4">
                  </video>';
        }

        echo '<div class="info" style="padding: 15px;">
                <h3 style="margin: 0; font-size: 16px; color: #333;">' . $titulo . '</h3>
                </div>
              <div class="btns-acciones" style="display: flex; gap: 10px; padding: 0 15px 15px 15px;">
                <a href="edita.php?id='.$row['id'].'" class="btn-edit" style="flex: 1; text-align: center; padding: 8px; border: 1px solid #ddd; border-radius: 6px; text-decoration: none; color: #666; font-size: 13px;">Editar</a>
                <a href="php/elimina.php?id='.$row['id'].'" class="btn-delete" style="flex: 1; text-align: center; padding: 8px; border: 1px solid #ff5e5e; border-radius: 6px; text-decoration: none; color: #ff5e5e; font-size: 13px;" onclick="return confirm(\'¿Borrar video?\')">Eliminar</a>
              </div>
            </div>';
    }
} else {
    echo "<p style='padding:40px; text-align:center; color:#999;'>No hay videos en esta categoría.</p>";
}
?>