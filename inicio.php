<?php
session_start();
// Si ya inició sesión antes, lo mandamos a la calculadora
if(isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatrixUVG - El motor de derivadas paso a paso</title>
    <link rel="stylesheet" href="style.css">
    
    <script>window.MathJax = { tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] } };</script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        /* Estilos exclusivos para la Landing Page */
        .hero-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
            min-height: calc(100vh - 80px);
            gap: 50px;
        }
        .hero-text { flex: 1; max-width: 600px; }
        .hero-text .badge {
            display: inline-block;
            background: rgba(0, 255, 136, 0.1);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            border: 1px solid rgba(0, 255, 136, 0.2);
        }
        .hero-text h1 { font-size: 56px; font-weight: 800; line-height: 1.1; margin-bottom: 25px; color: white; letter-spacing: -1px; }
        .text-gradient { background: linear-gradient(to right, var(--primary), #00b3ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-text p { font-size: 19px; color: var(--text-muted); margin-bottom: 40px; line-height: 1.6; }

        .hero-buttons { display: flex; gap: 20px; }
        .btn-start { background: var(--primary); color: #000; padding: 16px 32px; border-radius: 8px; font-size: 16px; font-weight: 700; text-decoration: none; transition: 0.3s; }
        .btn-start:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0, 255, 136, 0.2); }
        .btn-secondary { background: var(--panel-bg); color: white; border: 1px solid var(--border-color); padding: 16px 32px; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; transition: 0.3s; }
        .btn-secondary:hover { border-color: var(--text-muted); background: rgba(255,255,255,0.05); }

        .hero-visual { flex: 1; display: flex; justify-content: flex-end; }
        .floating-card {
            background: var(--panel-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 450px;
            /* Efecto 3D flotante */
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
            transition: transform 0.5s ease;
        }
        .floating-card:hover { transform: perspective(1000px) rotateY(0deg) rotateX(0deg); }
        .mockup-header { display: flex; gap: 8px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; }
        .dot { width: 12px; height: 12px; border-radius: 50%; }
        .dot.red { background: #ff5f56; }
        .dot.yellow { background: #ffbd2e; }
        .dot.green { background: #27c93f; }
        .math-preview { color: white; font-size: 18px; line-height: 2; }
        .math-preview span { color: var(--text-muted); font-size: 14px; display: block; margin-top: 10px; margin-bottom: 5px;}

        @media (max-width: 900px) {
            .hero-container { flex-direction: column; text-align: center; padding: 40px 20px; }
            .hero-buttons { justify-content: center; }
            .hero-visual { display: none; }
        }
    </style>
</head>
<body>
    
    <nav class="navbar">
        <div class="logo">Matrix<span>UVG</span></div>
        <div class="nav-links">
            <a href="login.php" class="nav-item">Iniciar Sesión</a>
            <a href="index.php" class="btn-login">Probar Calculadora</a>
        </div>
    </nav>

    <div class="hero-container">
        <div class="hero-text">
            <div class="badge">Versión 1.0 (BETA)</div>
            <h1>Resuelve derivadas complejas con <span class="text-gradient">Inteligencia Artificial</span></h1>
            <p>Deja de pelear con la regla de la cadena. Ingresa tu ecuación o sube una foto, y nuestro motor te explicará el procedimiento matemático paso a paso con formato profesional.</p>
            <div class="hero-buttons">
                <a href="index.php" class="btn-start">Empezar como Invitado</a>
                <a href="login.php" class="btn-secondary">Iniciar Sesión</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="floating-card">
                <div class="mockup-header">
                    <div class="dot red"></div>
                    <div class="dot yellow"></div>
                    <div class="dot green"></div>
                </div>
                <div class="math-preview">
                    <span>Entrada escaneada:</span>
                    $$ \frac{d}{dx} \left[ \sin(x^2) \cdot e^x \right] $$
                    <span>Solución en proceso:</span>
                    $$ f'(x) = e^x \sin(x^2) + 2x e^x \cos(x^2) $$
                </div>
            </div>
        </div>
    </div>

</body>
</html>