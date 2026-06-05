<?php
session_start();
// Si alguien intenta entrar sin iniciar sesión, lo pateamos al login
if(!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
require 'conexion.php';

// Traemos los cálculos del usuario, ordenados del más reciente al más viejo
$stmt = $pdo->prepare("SELECT * FROM historial WHERE usuario_id = :uid ORDER BY fecha DESC");
$stmt->execute(['uid' => $_SESSION['usuario_id']]);
$historial = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Historial - MatrixUVG</title>
    <link rel="stylesheet" href="style.css">
    
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    
    <style>
        .historial-container { max-width: 800px; margin: 40px auto; padding: 20px; }
        .historial-card { background: var(--panel-bg); border: 1px solid var(--border-color); border-radius: 12px; padding: 25px; margin-bottom: 25px; }
        .fecha { color: var(--text-muted); font-size: 13px; margin-bottom: 15px; font-weight: 600; }
        .ecuacion-titulo { background: var(--bg-color); padding: 15px; border-radius: 8px; color: var(--primary); font-size: 20px; border-left: 4px solid var(--primary); margin-bottom: 20px; overflow-x: auto; }
        .resultado-content { font-size: 15px; line-height: 1.7; color: var(--text-main); border-top: 1px dashed var(--border-color); padding-top: 20px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">Matrix<span>UVG</span></div>
        <div class="nav-links">
            <a href="index.php" class="nav-item">Calculadora</a>
            <a href="historial.php" class="nav-item" style="color: white;">Historial</a>
            <a href="logout.php" class="btn-login" style="background: rgba(255,85,85,0.1); color: #ff5555; border-color: transparent;">Cerrar Sesión (<?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>)</a>
        </div>
    </nav>

    <div class="historial-container">
        <h2 style="margin-bottom: 30px;">Mi Historial de Cálculos</h2>

        <?php if(count($historial) == 0): ?>
            <div class="historial-card" style="text-align: center; color: var(--text-muted);">
                Aún no tienes cálculos guardados. ¡Ve a la calculadora y resuelve tu primera derivada!
            </div>
        <?php else: ?>
            <?php foreach($historial as $item): ?>
                <div class="historial-card">
                    <div class="fecha">⏱️ <?php echo date('d/m/Y H:i', strtotime($item['fecha'])); ?></div>
                    <div class="ecuacion-titulo">$$ <?php echo htmlspecialchars($item['ecuacion']); ?> $$</div>
                    <div class="resultado-content" id="res-<?php echo $item['id']; ?>"></div>
                </div>
                <script>
                    // Usamos Marked.js para limpiar el formato de IA
                    document.getElementById('res-<?php echo $item['id']; ?>').innerHTML = marked.parse(`<?php echo addslashes($item['resultado']); ?>`);
                </script>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>