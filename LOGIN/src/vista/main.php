<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html?error=Debes iniciar sesión para acceder.");
    exit();
}
$identificacion = htmlspecialchars($_SESSION['identificacion']);
$nombres = htmlspecialchars($_SESSION['nombres']);
$apellidos = htmlspecialchars($_SESSION['apellidos']);
$email = htmlspecialchars($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido al Sistema</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #a4b669;}
        .data-box { max-width: 600px; margin: auto; padding: 30px; border: 2px solid #333; border-radius: 8px; background-color: rgb(213, 220, 144)}
        h2 { text-align: center; color: #333; }
        .data-item { margin-bottom: 15px; border-bottom: 1px dashed #ccc; padding-bottom: 5px;}
        .data-label { font-weight: bold; width: 150px; display: inline-block;}
        .logout-btn { background-color: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-top: 30px; display: block; width: 100%; }
    </style>
</head>
<body>
    <div class="data-box">
        <h2>👋 Bienvenido, <?php echo $nombres; ?></h2>
        <p>A continuación, se muestran sus datos registrados:</p>

        <div class="data-item">
            <span class="data-label">Identificación:</span>
            <span><?php echo $identificacion; ?></span>
        </div>
        
        <div class="data-item">
            <span class="data-label">Nombre Completo:</span>
            <span><?php echo $nombres . ' ' . $apellidos; ?></span>
        </div>
        
        <div class="data-item">
            <span class="data-label">Correo Electrónico:</span>
            <span><?php echo $email; ?></span>
        </div>

        <form action="../controlador/cerrar_sesion.php" method="POST">
            <button type="submit" class="logout-btn">Cerrar Sesión</button>
        </form>
    </div>
</body>
</html>
