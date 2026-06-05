<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MatrixUVG - Motor Inteligente de Derivadas</title>
    <link rel="stylesheet" href="style.css">
    
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script> 
    <script>window.MathJax = { tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] } };</script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    
    <script defer src="https://unpkg.com/mathlive"></script>
</head>
<body>

    <nav class="navbar">
        <div class="logo">Matrix<span>UVG</span></div>
        <div class="nav-links">
            <a href="index.php" class="nav-item">Calculadora</a>
            
            <?php if(isset($_SESSION['usuario_id'])): ?>
                <a href="historial.php" class="nav-item">Historial</a>
                <a href="logout.php" class="btn-login" style="background: rgba(255,85,85,0.1); color: #ff5555; border-color: transparent;">Cerrar Sesión (<?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="workspace">
        
        <div class="calc-panel">
            <h2 class="panel-title">Cálculo Diferencial</h2>
            
            <div class="input-container">
                <math-field id="ecuacion" class="math-input" virtual-keyboard-mode="manual"></math-field>
            </div>

            <div class="grid-botones">
                <button class="btn-calc btn-action" onclick="borrarTodo()">AC</button>
                <button class="btn-calc btn-action" onclick="borrarUltimo()">⌫</button>
                <button class="btn-calc btn-operator" onclick="insertar('\\frac{d}{dx}')">d/dx</button>
                <button class="btn-calc" onclick="insertar('(')">(</button>
                <button class="btn-calc" onclick="insertar(')')">)</button>
                <button class="btn-calc btn-operator" onclick="insertar('\\frac{#@}{#?}')">a/b</button>
                
                <button class="btn-calc" onclick="insertar('7')">7</button>
                <button class="btn-calc" onclick="insertar('8')">8</button>
                <button class="btn-calc" onclick="insertar('9')">9</button>
                <button class="btn-calc btn-operator" onclick="insertar('\\cdot')">·</button>
                <button class="btn-calc btn-operator" onclick="insertar('\\div')">÷</button>
                <button class="btn-calc fn-btn" onclick="insertar('\\sqrt{#0}')">√</button>

                <button class="btn-calc" onclick="insertar('4')">4</button>
                <button class="btn-calc" onclick="insertar('5')">5</button>
                <button class="btn-calc" onclick="insertar('6')">6</button>
                <button class="btn-calc btn-operator" onclick="insertar('+')">+</button>
                <button class="btn-calc btn-operator" onclick="insertar('-')">-</button>
                <button class="btn-calc fn-btn" onclick="insertar('^2')">x²</button>

                <button class="btn-calc" onclick="insertar('1')">1</button>
                <button class="btn-calc" onclick="insertar('2')">2</button>
                <button class="btn-calc" onclick="insertar('3')">3</button>
                <button class="btn-calc fn-btn" onclick="insertar('\\sin(')">sin</button>
                <button class="btn-calc fn-btn" onclick="insertar('\\cos(')">cos</button>
                <button class="btn-calc fn-btn" onclick="insertar('^{#0}')">xⁿ</button>

                <button class="btn-calc" onclick="insertar('0')">0</button>
                <button class="btn-calc" onclick="insertar('.')">.</button>
                <button class="btn-calc" onclick="insertar('x')">x</button>
                <button class="btn-calc fn-btn" onclick="insertar('\\ln(')">ln</button>
                <button class="btn-calc fn-btn" onclick="insertar('e^{#0}')">eⁿ</button>
                <button class="btn-calc fn-btn" onclick="insertar('\\pi')">π</button>
            </div>

            <div class="upload-container">
              <input type="file" id="imagen-input" accept="image/*">
                <input type="file" id="imagen-input" accept="image/*" capture="environment">
                <div style="display: flex; justify-content: space-between; width: 100%; margin-top: 5px;">
                    <span id="file-name" class="file-name">Ningún archivo seleccionado</span>
                    <span id="quitar-foto" style="display: none; color: #ff6b6b; font-size: 13px; cursor: pointer; font-weight: 600;" onclick="quitarFoto()">❌ Quitar foto</span>
                </div>
            </div>

            <div class="options-section">
                <select id="modo-respuesta" class="custom-select">
                    <option value="detallado">Explicación detallada</option>
                    <option value="directo">Solo procedimiento matemático</option>
                </select>
            </div>

            <button class="btn-derivar" onclick="resolverDerivada()">CALCULAR</button>
        </div>

        <div class="result-panel">
            <h2 class="panel-title">Solución</h2>
            
            <div id="cargando" class="loader">
                <div class="spinner"></div> Procesando...
            </div>
            
            <div id="resultado-caja" class="resultado-vacio">
                El resultado y los pasos aparecerán aquí...
            </div>
        </div>

    </div>

    <script>
        // Lógica para actualizar el nombre del archivo y mostrar botón de quitar
        document.getElementById('imagen-input').addEventListener('change', function(e) {
            let tieneArchivo = e.target.files.length > 0;
            document.getElementById('file-name').textContent = tieneArchivo ? e.target.files[0].name : "Ningún archivo seleccionado";
            document.getElementById('quitar-foto').style.display = tieneArchivo ? 'inline' : 'none';
        });

        // Función para eliminar la foto de la memoria
        function quitarFoto() {
            document.getElementById('imagen-input').value = '';
            document.getElementById('file-name').textContent = 'Ningún archivo seleccionado';
            document.getElementById('quitar-foto').style.display = 'none';
        }

        // FUNCIONES PARA EL LIENZO MATEMÁTICO (MathLive)
        function insertar(comando) { 
            const mf = document.getElementById('ecuacion');
            mf.executeCommand(['insert', comando]);
            mf.focus();
        }
        
        function borrarTodo() { 
            document.getElementById('ecuacion').value = ''; 
            quitarFoto(); // Borra el texto Y la foto
        }
        
        function borrarUltimo() { document.getElementById('ecuacion').executeCommand('deleteBackward'); }

        function obtenerBase64(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = () => resolve(reader.result.split(',')[1]);
                reader.onerror = error => reject(error);
            });
        }

        async function resolverDerivada() {
            const ecuacion = document.getElementById('ecuacion').value;
            const inputImagen = document.getElementById('imagen-input');
            const modoSeleccionado = document.getElementById('modo-respuesta').value;
            const cargando = document.getElementById('cargando');
            const resultadoCaja = document.getElementById('resultado-caja');

            if (!ecuacion && inputImagen.files.length === 0) {
                alert("Por favor, ingresa una ecuación o adjunta una imagen.");
                return;
            }

            cargando.style.display = 'flex';
            resultadoCaja.style.display = 'none';
            resultadoCaja.innerHTML = ''; 
            resultadoCaja.classList.remove('resultado-vacio');
            
            let imagenBase64 = "";
            if (inputImagen.files.length > 0) {
                imagenBase64 = await obtenerBase64(inputImagen.files[0]);
            }

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ ecuacion: ecuacion, imagen: imagenBase64, modo: modoSeleccionado })
                });

                const data = await response.json();
                cargando.style.display = 'none';
                resultadoCaja.style.display = 'block';

                if (data.candidates && data.candidates[0].content.parts[0].text) {
                    marked.setOptions({ breaks: true });
                    let textoLimpio = marked.parse(data.candidates[0].content.parts[0].text);
                    resultadoCaja.innerHTML = textoLimpio;
                    
                    if (window.MathJax) {
                        MathJax.typesetPromise([resultadoCaja]).catch(function (err) {
                            console.error('Error de MathJax: ', err.message);
                        });
                    }
                } else if (data.error) {
                    resultadoCaja.innerText = "Error: " + (data.error.message || JSON.stringify(data.error));
                }
            } catch (error) {
                cargando.style.display = 'none';
                resultadoCaja.style.display = 'block';
                resultadoCaja.innerText = "Error de conexión con el servidor.";
            }
        }
    </script>
</body>
</html>