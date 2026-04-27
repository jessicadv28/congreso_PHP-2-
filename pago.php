<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago - Congreso 2026</title>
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

    <main class="container" style="text-align:center;">
        <h2>Confirmación de Pago</h2>
        <div class="card" style="max-width: 500px; margin: 2rem auto;">
            <p style="font-size: 1.2rem;">Hola <strong><?php echo isset($_SESSION['nombre_usuario']) ? $_SESSION['nombre_usuario'] : 'Usuario'; ?></strong></p>
            <p style="font-size: 1.5rem; color: var(--primary-color);">Total a pagar: <strong>$<?php echo isset($_SESSION['monto']) ? $_SESSION['monto'] : '0'; ?> MXN</strong></p>
            <br><hr style="border-top: 1px solid #ccc; margin-bottom: 1.5rem;"><br>

            <a href="index.php?pago=exito" onclick="alert('Simulación: Pago procesado con éxito en PayPal. ¡Gracias por registrarte!');">
                <img src="https://www.paypalobjects.com/webstatic/en_US/i/buttons/buy-logo-large.png" alt="Pagar con PayPal" style="cursor: pointer; max-width: 100%;">
            </a>
            <br><br><br>
            <a href="index.php?pago=exito" class="btn" onclick="alert('Simulación: Pago procesado con éxito. ¡Gracias por registrarte!');">Simular Pago Exitoso</a>
        </div>
    </main>

    <footer style="margin-top: auto;">
        <p>&copy; 2026 Congreso de Tecnología y Sistemas. Todos los derechos reservados.</p>
    </footer>
</body>
</html>