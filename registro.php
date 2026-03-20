<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - VideoTube</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #ff5e5e; --bg: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 380px; position: relative; }
        .btn-close { position: absolute; top: 20px; right: 20px; color: #ccc; text-decoration: none; font-size: 20px; }
        h1 { color: #333; margin: 0 0 10px 0; font-size: 28px; }
        .cancel { color: var(--primary); text-decoration: none; font-size: 14px; font-weight: bold; display: block; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; font-size: 14px; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; font-size: 16px; margin-bottom: 20px; transition: 0.3s; }
        input:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(255, 94, 94, 0.1); }
        .btn-register { background: var(--primary); color: white; border: none; padding: 15px; width: 100%; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .btn-register:hover { background: #e04a4a; transform: translateY(-2px); }
        .footer-info { font-size: 12px; color: #aaa; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <a href="index.php" class="btn-close">&times;</a>
        <h1>Registrar</h1>
        <a href="index.php" class="cancel">Cancelar</a>

        <form action="php/procesar-registro.php" method="POST">
            <label>Nombre <span style="color:var(--primary)">*</span></label>
            <input type="text" name="nombre" placeholder="Tu nombre" required>

            <label>Correo electrónico <span style="color:var(--primary)">*</span></label>
            <input type="email" name="correo" placeholder="ejemplo@correo.com" required>

            <label>Contraseña <span style="color:var(--primary)">*</span></label>
            <input type="password" name="password" placeholder="Crea una contraseña" required>

            <button type="submit" class="btn-register">Crear cuenta</button>
            <div class="footer-info">* Todos los campos son obligatorios</div>
        </form>
    </div>
</body>
</html>