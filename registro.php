<?php
session_start();
if(isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit; }
require 'conexion.php'; 
$error = '';
$exito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Verificar si el usuario o el correo ya existen
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = :usuario OR correo = :correo");
    $stmt->execute(['usuario' => $usuario, 'correo' => $correo]);
    
    if ($stmt->fetch()) {
        $error = "Este usuario o correo ya está en uso. Por favor intenta con otros.";
    } else {
        // Encriptar y guardar el nuevo usuario con su correo
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, correo, password) VALUES (:usuario, :correo, :password)");
        if ($stmt->execute(['usuario' => $usuario, 'correo' => $correo, 'password' => $hash])) {
            $exito = "¡Cuenta creada con éxito! Ya puedes iniciar sesión.";
        } else {
            $error = "Error al crear la cuenta.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta - MatrixUVG</title>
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
        <div class="login-title">Crear Cuenta</div>
        <div class="login-subtitle">Únete para guardar el historial de tus derivadas</div>
        
        <?php if($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>
        <?php if($exito): ?><div class="exito-msg"><?php echo $exito; ?></div><?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="usuario" class="login-input" placeholder="Elige un nombre de usuario" required>
            <input type="email" name="correo" class="login-input" placeholder="Tu correo electrónico" required>
            <input type="password" name="password" class="login-input" placeholder="Crea una contraseña" required>
            <button type="submit" class="btn-derivar">Registrarse</button>
        </form>
        <a href="login.php" class="enlace-abajo">¿Ya tienes cuenta? Inicia sesión aquí</a>
    </div>
</body>
</html>