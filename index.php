<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Congreso de Tecnología y Sistemas 2026</title>
    <link rel="stylesheet" href="css/style.css">
    
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    
    <style>
        .slick-prev:before, .slick-next:before { color: var(--primary-color) !important; }
        .slide-banner { height: 400px; display: flex !important; flex-direction: column; justify-content: center; align-items: center; color: white; border-radius: 8px; text-align: center; padding: 20px; margin: 0 5px; }
        .slide-banner h2 { color: var(--secondary-color); font-size: 2.8rem; text-shadow: 2px 2px 5px rgba(0,0,0,0.8); margin-bottom: 10px; }
        .slide-banner p { font-size: 1.5rem; text-shadow: 1px 1px 3px rgba(0,0,0,0.8); font-weight: bold; }
    </style>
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

    <main>
        <?php if(isset($_GET['pago']) && $_GET['pago'] == 'exito'): ?>
            <div style="background-color: #d4edda; color: #155724; padding: 2rem; text-align: center; margin: 1rem auto; width: 90%; max-width: 800px; border: 2px solid #c3e6cb; border-radius: 8px;">
                <h2 style="margin-bottom: 10px;">¡Registro completado con éxito!</h2>
                <a href="recibo.php" class="btn" style="background-color: #28a745; color: white;">📥 Descargar tu Recibo en PDF</a>
            </div>
        <?php endif; ?>

        <section class="slider-container container" style="margin-top: 1rem;">
            <div class="main-slider">
                <div><div class="slide-banner" style="background: linear-gradient(rgba(0,59,92,0.7), rgba(0,59,92,0.7)), url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80') center/cover;"><h2>Bienvenidos al Congreso 2026</h2><p>Innovación y Desarrollo</p></div></div>
                <div><div class="slide-banner" style="background: linear-gradient(rgba(0,59,92,0.7), rgba(0,59,92,0.7)), url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80') center/cover;"><h2>Ponentes Internacionales</h2><p>Aprende de los expertos</p></div></div>
                <div><div class="slide-banner" style="background: linear-gradient(rgba(0,59,92,0.8), rgba(0,59,92,0.8)), url('https://images.unsplash.com/photo-1515187029135-18ee286d815b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80') center/cover;"><h2>Sede: Torreón, Coahuila</h2><p>Centro de Convenciones</p></div></div>
            </div>
        </section>

        <section class="hero" style="margin-top: 2rem; border-radius: 8px; width: 90%; max-width: 1200px; margin-left: auto; margin-right: auto;">
            <h1>Congreso Internacional de Tecnología y Sistemas</h1>
            <p>20 al 22 de Octubre, 2026 | Modalidad Presencial y Virtual</p>
            <br><a href="registro.php" class="btn">Regístrate Ahora</a>
        </section>

        <section class="container" style="text-align: center; margin-top: 2rem;">
            <div id="countdown" style="font-size: 1.5rem; font-weight: bold; background: white; padding: 1.5rem; border-radius: 8px; color: var(--primary-color);">
                Calculando tiempo para el evento...
            </div>
        </section>
    </main>

    <footer style="margin-top: 2rem;"><p>&copy; 2026 Congreso de Tecnología y Sistemas.</p></footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    
    <script>
        // EJECUCIÓN JQUERY
        $(document).ready(function(){
            $('.main-slider').slick({ autoplay: true, autoplaySpeed: 3500, dots: true, arrows: true, fade: true });
        });

        // EJECUCIÓN JS LIBRE
        const targetDate = new Date("Oct 20, 2026 09:00:00").getTime();
        setInterval(function() {
            const now = new Date().getTime();
            const distance = targetDate - now;
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            document.getElementById("countdown").innerHTML = `Faltan <strong>${days}</strong> días, <strong>${hours}</strong> horas, <strong>${minutes}</strong> minutos y <strong>${seconds}</strong> segundos para el gran evento.`;
        }, 1000);
    </script>
</body>
</html>