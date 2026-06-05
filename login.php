<?php
session_start();
if(isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

require 'conexion.php'; 
$error = '';
$usuario_temp = ''; // Variable para recordar el usuario que teclearon

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);
    $usuario_temp = $usuario; // Guardamos lo que escribieron
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, usuario, password FROM usuarios WHERE usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['usuario'];
        header("Location: index.php"); 
        exit;
    } else {
        // Mejoramos el error agregando el enlace directo a recuperar contraseña
        $error = "Usuario o contraseña incorrectos. <br><a href='recuperar.php' style='color: #ffb3b3; text-decoration: underline; font-weight: 600; display: inline-block; margin-top: 8px; transition: 0.2s;'>¿Olvidaste tu contraseña? Recupérala aquí.</a>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - MatrixUVG</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at top right, rgba(0, 255, 136, 0.05), transparent 40%),
                              radial-gradient(circle at bottom left, rgba(0, 179, 255, 0.05), transparent 40%);
        }
        .navbar { width: 100%; position: absolute; top: 0; box-sizing: border-box; }
        
        .login-wrapper {
            background: var(--panel-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            text-align: center;
            margin-top: 60px;
        }
        
        .login-title { font-size: 24px; font-weight: 700; color: white; margin-bottom: 10px; }
        .login-subtitle { color: var(--text-muted); font-size: 14px; margin-bottom: 30px; }
        
        .login-input { 
            width: 100%; 
            padding: 14px 16px; 
            margin-bottom: 15px; 
            background: #0d1117; 
            color: white; 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-size: 15px; 
            outline: none; 
            transition: 0.2s;
        }
        .login-input:focus { border-color: var(--primary); }
        
        /* Modificamos la caja de error para que se vea mejor con el enlace adentro */
        .error-msg { color: #ff6b6b; font-size: 14px; background: rgba(255,85,85,0.1); padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid rgba(255,85,85,0.2); line-height: 1.4; }
        .error-msg a:hover { color: white !important; }

        .btn-derivar { margin-top: 10px; font-size: 16px; padding: 14px; width: 100%; cursor: pointer;}
        
        .divider { display: flex; align-items: center; margin: 25px 0; color: var(--text-muted); font-size: 13px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border-color); }
        .divider span { padding: 0 10px; }
        
        .btn-google { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; background: transparent; color: var(--text-main); border: 1px solid var(--border-color); padding: 14px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: 0.2s; text-decoration: none; }
        .btn-google:hover { background: rgba(255,255,255,0.05); border-color: var(--text-muted); }
        .google-icon { width: 20px; height: 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">Matrix<span>UVG</span></div>
        <div class="nav-links">
            <a href="inicio.php" class="nav-item">Volver al Inicio</a>
        </div>
    </nav>

    <div class="login-wrapper">
        <div class="login-title">Bienvenido de nuevo</div>
        <div class="login-subtitle">Ingresa tus credenciales para acceder a tu historial</div>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="text" name="usuario" class="login-input" placeholder="Nombre de usuario" value="<?php echo htmlspecialchars($usuario_temp); ?>" required>
            <input type="password" name="password" class="login-input" placeholder="Contraseña" required>
            <button type="submit" class="btn-derivar">Ingresar a la Plataforma</button>
        </form>

        <div class="divider"><span>O CONTINUAR CON</span></div>

        <button class="btn-google" onclick="alert('La integración con la API de Google Sign-In estará disponible en la Versión 2.0')">
            <svg class="google-icon" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            Continuar con Google
        </button>

        <div style="margin-top: 25px; display: flex; flex-direction: column; gap: 10px;">
            <a href="registro.php" style="color: var(--primary); font-size: 14px; text-decoration: none; font-weight: 600;">¿No tienes cuenta? Regístrate aquí</a>
        </div>
    </div>
</body>
</html>