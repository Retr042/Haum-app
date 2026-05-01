<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/contacto.css">
    <title>Información de contacto</title>
</head>

<body>
    <div id="particles-js"></div>

    <nav class="sidebar">
        <div class="logo-menu">
            <h2 class="logo">Haum</h2>
            <i class='toggle-btn'>H</i>
        </div>
        <ul class="list">
            <li class="list-item"><a href="inicio.php"><i class='bx bx-home-smile'></i><span class="link-name">Home</span></a></li>
            <li class="list-item"><a href="focos.php"><i class='bx bx-bulb'></i><span class="link-name">Luces</span></a></li>
            <li class="list-item"><a href="RGB.php"><i class='bx bx-adjust'></i><span class="link-name">RGB</span></a></li>
            <li class="list-item"><a href="puerta.php"><i class='bx bx-user-circle'></i><span class="link-name">Puertas</span></a></li>
            <li class="list-item active"><a href="contacto.php"><i class='bx bx-world'></i><span class="link-name">Contacto</span></a></li>
            <li class="list-item"><a href="php/cerrar_sesion.php" onclick="return confirm('¿Cerrar sesión?');"><i class='bx bx-log-out'></i><span class="link-name">Salir</span></a></li>
        </ul>
    </nav>

    <main class="infotext">
        <header class="header-section">
            <h1 class="main-title">Desarrollador & Proyecto</h1>
        </header>

        <div class="contacto-grid">
            <section class="control-card profile-card">
                <div class="profile-icon">
                    <i class='bx bx-code-alt'></i>
                </div>
                <h2 class="dev-name">Rodrigo Reyes</h2>
                <p class="dev-role">Desarrollador Lead - Proyecto de Tesis</p>
                
                <div class="contact-links">
                    <a href="https://github.com/Retr042" target="_blank" class="btn-futurista">
                        <i class='bx bxl-github'></i> GitHub
                    </a>
                    <a href="https://www.linkedin.com/in/hugo-reyes-16b932164/" target="_blank" class="btn-futurista">
                        <i class='bx bxl-linkedin-square'></i> LinkedIn
                    </a>
                    <a href="mailto:rodrigoreyes42@aragon.unam.mx" class="btn-futurista">
                        <i class='bx bx-envelope'></i> Contactame!
                    </a>
                </div>
            </section>

            <section class="control-card info-card">
                <h3 class="label-futurista">Institución</h3>
                <p class="text-white">Facultad de Estudios Superiores Aragón - UNAM</p>
                <p class="text-white"> Grupo de Investigacion y Desarrollo en Electrónica Aplicada (IDEA)</p>               
                <h3 class="label-futurista">Asesor de Tesis</h3>
                <p class="text-white">Mtro. Juan Manuel Hernandez Contreras</p>

                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15046.215364306641!2d-99.05351677816861!3d19.474793740373332!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1fb1ae7b9f1c7%3A0x501a154bf16c02f1!2sFacultad%20de%20Estudios%20Superiores%20Arag%C3%B3n%20UNAM!5e0!3m2!1ses-419!2smx!4v1768254493935!5m2!1ses-419!2smx" 
                        width="600" 
                        height="450" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </section>
        </div>
    </main>

    <script src="assets/js/sidebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS.load('particles-js', 'assets/particles.json');
    </script>
</body>
</html>