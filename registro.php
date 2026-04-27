<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Congreso 2026</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">TechCongreso '26</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="registro.php">Registro</a></li>
                <li><a href="admin_dashboard.php">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h2>Registro de Participantes</h2>
        <div class="card" style="max-width: 500px; margin: auto;">
            <form id="formRegistro" action="procesar_registro.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Angel Valdez">
                    <small id="msgNombre" style="color:red;"></small>
                </div>
                <div class="form-group">
                    <label>Correo:</label>
                    <input type="text" id="correo" name="correo" placeholder="ejemplo@correo.com">
                    <small id="msgCorreo" style="color:red;"></small>
                </div>
                <div class="form-group">
                    <label>Tipo:</label>
                    <select name="tipo_registro" id="selectorTipo">
                        <option value="participante">Participante ($500)</option>
                        <option value="ponente">Ponente ($1,200)</option>
                    </select>
                </div>
                <div id="seccionArchivo" style="display:none; margin-top:10px; background:#f0f0f0; padding:10px;">
                    <label>Subir resumen (PDF):</label>
                    <input type="file" name="archivo">
                </div>
                <button type="submit" class="btn" style="width:100%; margin-top:10px;">Registrar</button>
            </form>
        </div>
    </main>

    <script>
        // 1. USO DE DOM: addEventListener para el selector
        document.getElementById('selectorTipo').addEventListener('change', function() {
            // 2. USO DE DOM: Cambiar estilo (display)
            const seccion = document.getElementById('seccionArchivo');
            seccion.style.display = (this.value === 'ponente') ? 'block' : 'none';
        });

        // VALIDACIÓN CON EXPRESIÓN REGULAR
        document.getElementById('formRegistro').addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value;
            const correo = document.getElementById('correo').value;
            const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            let error = false;

            if(nombre.length < 3) {
                // 3. USO DE DOM: Modificar textContent
                document.getElementById('msgNombre').textContent = "Nombre demasiado corto";
                error = true;
            }
            if(!regexCorreo.test(correo)) {
                document.getElementById('msgCorreo').textContent = "Correo inválido";
                error = true;
            }

            if(error) e.preventDefault();
        });
    </script>
</body>
</html>