<?php
session_start();
if(isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
require 'conexion.php'; 
$error = '';
$exito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $nueva_password = $_POST['nueva_password'];

    // Verificamos que el usuario exista
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    
    if ($stmt->fetch()) {
        // Encriptamos la nueva contraseña y actualizamos la base de datos
        $hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE usuarios SET password = :password WHERE usuario = :usuario");
        $update->execute(['password' => $hash, 'usuario' => $usuario]);
        $exito = "Contraseña restablecida exitosamente. Ya puedes iniciar sesión.";
    } else {
        $error = "No encontramos ninguna cuenta con ese nombre de usuario.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña - MatrixUVG</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; background-color: var(--bg-color); background-image: radial-gradient(circle at top right, rgba(0, 255, 136, 0.05), transparent 40%), radial-gradient(circle at bottom left, rgba(0, 179, 255, 0.05), transparent 40%); }
        .navbar { width: 100%; position: absolute; top: 0; box-sizing: border-box; }
        .login-wrapper { background: var(--panel-bg); border: 1px solid var(--border-color); border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); text-align: center; margin-top: 60px; }
        .login-title { font-size: 24px; font-weight: 700; color: white; margin-bottom: 10px; }
        .login-subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 30px; }
        .login-input { width: 100%; padding: 14px 16px; margin-bottom: 15px; background: #0d1117; color: white; border: 1px solid var(--border-color); border-radius: 8px; box-sizing: border-box; font-size: 15px; outline: none; transition: 0.2s; }
        .login-input:focus { border-color: var(--primary); }
        .error-msg { color: #ff6b6b; font-size: 13px; background: rgba(255,85,85,0.1); padding: 10px; border-radius: 6px; margin-bottom: 20px; border: 1px solid rgba(255,85,85,0.2); }
        .exito-msg { color: var(--primary); font-size: 13px; background: rgba(0,255,136,0.1); padding: 10px; border-radius: 6px; margin-bottom: 20px; border: 1px solid rgba(0,255,136,0.2); }
        .btn-derivar { margin-top: 10px; font-size: 16px; padding: 14px; width: 100%; cursor: pointer; }
        .enlace-abajo { display: block; margin-top: 25px; color: var(--text-muted); font-size: 14px; text-decoration: none; transition: 0.2s; }
        .enlace-abajo:hover { color: white; }
    </style>
</head>
<body>
    <nav class="navbar"><div class="logo">Matrix<span>UVG</span></div></nav>
    <div class="login-wrapper">
        <div class="login-title">Recuperar Contraseña</div>
        <div class="login-subtitle">Ingresa tu usuario y establece una nueva contraseña</div>
        
        <?php if($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>
        <?php if($exito): ?><div class="exito-msg"><?php echo $exito; ?></div><?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="usuario" class="login-input" placeholder="Nombre de usuario" required>
            <input type="password" name="nueva_password" class="login-input" placeholder="Nueva contraseña" required>
            <button type="submit" class="btn-derivar">Actualizar Contraseña</button>
        </form>
        <a href="login.php" class="enlace-abajo">Volver al Inicio de Sesión</a>
    </div>
</body>
</html>