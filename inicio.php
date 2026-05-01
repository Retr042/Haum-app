<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: INICIO_SESION.php');
    exit();
}

// Leemos la IP que el .bat inyectará en Docker. 
// Si no existe, usamos la IP por la que el navegador entró.
$ip_key = getenv('HOST_IP') ?: explode(':', $_SERVER['HTTP_HOST'])[0];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>HAUM - Inicio</title>
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/inicio.css">
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/3.0.7/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <div id="particles-js"></div>

    <nav class="sidebar">
        <div class="logo-menu">
            <h2 class="logo">Haum</h2>
            <i class='toggle-btn'>H</i>
        </div>

        <ul class="list">
            <li class="list-item active">
                <a href="inicio.php">
                    <i class='bx bx-home-smile'></i>
                    <span class="link-name" style="--i:1;">Home</span>
                </a>
            </li>
            <li class="list-item">
                <a href="focos.php">
                    <i class='bx bx-bulb'></i>
                    <span class="link-name" style="--i:2;">Luces</span>
                </a>
            </li>
            <li class="list-item">
                <a href="RGB.php">
                    <i class='bx bx-adjust'></i>
                    <span class="link-name" style="--i:3;">RGB</span>
                </a>
            </li>
            <li class="list-item">
                <a href="puerta.php">
                    <i class='bx bx-user-circle'></i>
                    <span class="link-name" style="--i:4;">Puertas</span>
                </a>
            </li>
            <li class="list-item">
                <a href="contacto.php">
                    <i class='bx bx-world'></i>
                    <span class="link-name" style="--i:5;">Contacto</span>
                </a>
            </li>
            <li class="list-item">
                <a href="php/cerrar_sesion.php" onclick="return confirm('¿Cerrar sesión?');">
                    <i class='bx bx-log-out'></i>
                    <span class="link-name" style="--i:6;">Salir</span>
                </a>
            </li>
        </ul>
    </nav>

    <main class="infotext">
        <h1 class="main-title">Conectar Dispositivos HAUM</h1>
        <div class="ip-container">
            <h3 id="ipDisplay">Tu IP Key: <?php echo $ip_key; ?></h3>
        </div>
        <h2>¿Qué dispositivo quieres configurar?</h2>
        <div class="instrucciones-card"> 
          <i class="bx bxs-caret-big-down bx-flashing "></i>  Haum Lock  <i class="bx bxs-caret-big-down bx-flashing "></i>        
          <p class="parrafo-instruccion"> CONFIGURACION DE DISPOSITIVO</p>
          <p class="parrafo-instruccion">
            1. Busque en las redes Wifi la red  <span>"LOCK CONFIG"</span> y seleccionela, cuando abra el portal WiFimanager seleccione "Configure Wifi"
          </p>
          <img src="/rodrigoreyes10/assets/img/Lock_1.jpeg" class="tutorial_image">
          <p class="parrafo-instruccion">
            3. Seleccione su red Wifi <span>(SSID)</span>
             , escriba su contraseña en  <span>Password</span>
             , dentro de <span>Direccion del servidor</span> 
             escriba los numeros que estan hasta arriba de esta pagina en el globo de texto "IP Key",
             y ponga un nombre UNICO Y CORTO en <span>Nombre de la puerta</span>
             , presione "Save", si llenó correctamente, el led se encendera de color <span class="green">verde</span>
          </p>
          <img src="/rodrigoreyes10/assets/img/Lock_3.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion"> REGISTRO DE DISPOSITIVO EN LA APLICACION</p>
          <p class="parrafo-instruccion"> 
            1. Abra la barra lateral y clickee<span>"Puertas"</span>
          </p>

          <p class="parrafo-instruccion">
            2. Presione <span>Agregar nuevo acceso</span>
          </p>
          <img src="/rodrigoreyes10/assets/img/Lock_4.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion">
            3. Y <span>Nueva Cerradura</span>
          </p>
          <img src="/rodrigoreyes10/assets/img/Lock_5.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion">
            4. Escriba el mismo nombre que el colocado en WifiManager en: <span>ID</span> y <span>Nombre del lugar</span>. Presione "Guardar"
          </p>
          <img src="/rodrigoreyes10/assets/img/Lock_6.jpeg" class="tutorial_image">
          <p class="parrafo-instruccion"> La cerradura esta lista</p>
        </div>

        <div class="instrucciones-card"> 
          <i class="bx bxs-caret-big-down bx-flashing "></i>  Haum Switch  <i class="bx bxs-caret-big-down bx-flashing "></i>
          
          <p class="parrafo-instruccion">
            CONFIGURACIÓN DE DISPOSITIVO
          </p>
          <p class="parrafo-instruccion">
            1. Busque en las redes Wifi la red  <span>"SWITCH CONFIG"</span> y seleccionela, cuando abra el portal WiFimanager seleccione "Configure Wifi"
          </p>
          <img src="/rodrigoreyes10/assets/img/Switch_1.jpeg" class="tutorial_image">
          <p class="parrafo-instruccion">
            2. Seleccione su red Wifi <span>(SSID)</span>
             , escriba su contraseña en  <span>Password</span>
             , dentro de <span>Direccion del servidor</span> 
             escriba los numeros que estan hasta arriba de esta pagina en el globo de texto "IP Key",
             y ponga un nombre UNICO Y CORTO en <span>Nombre del foco</span>
             , presione "Save". Si llenó correctamente, el led se encendera de color <span class="green">verde</span>
          </p>
          <img src="/rodrigoreyes10/assets/img/Switch_3.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion">
            REGISTRO DE DISPOSITIVO EN LA APLICACIÓN
          </p>
          <p class="parrafo-instruccion">
            1. Abra la barra lateral y clickee <span>"Switches"</span>
          </p>
          <p class="parrafo-instruccion">
            2. Seleccione <span>+ Nuevo</span>
          </p>
          <img src="/rodrigoreyes10/assets/img/Switch_4.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion">
            3. Escriba el mismo nombre que coloco al configurar su dispositivo (las mayusculas son importantes)
          </p>
          <img src="/rodrigoreyes10/assets/img/Switch_5.jpeg" class="tutorial_image">
          <p class="parrafo-instruccion">
             Su Switch esta listo para usar
          </p>

        </div>

        <div class="instrucciones-card"> 
          <i class="bx bxs-caret-big-down bx-flashing "></i>  Haum Card Module  <i class="bx bxs-caret-big-down bx-flashing "></i>
          <p class="parrafo-instruccion">
            1. Busque en las redes Wifi la red  <span>"Modulo Registro"</span> y seleccionela, cuando abra el portal WiFimanager seleccione "Configure Wifi"
          </p>
          <img src="/rodrigoreyes10/assets/img/Card_1.jpeg" class="tutorial_image">

          <p class="parrafo-instruccion">
            2. Seleccione su red Wifi <span>(SSID)</span>
             , escriba su contraseña en  <span>Password</span>
             , dentro de <span>Direccion del servidor</span> 
             escriba los numeros que estan hasta arriba de esta pagina en el globo de texto "IP Key"
          </p>
          <img src="/rodrigoreyes10/assets/img/Card_3.jpeg" class="tutorial_image">
          <p class="parrafo-instruccion"> Ya puede registrar tarjetas en sus cerraduras</p>
        </div>

          <div class="instrucciones-card"> 
            <i class="bx bxs-caret-big-down bx-flashing "></i>  Haum RBG  <i class="bx bxs-caret-big-down bx-flashing "></i>
          <p class="parrafo-instruccion">
            1. Busque en las redes Wifi la red  <span>"RGB CONFIG"</span> y seleccionela, cuando abra el portal WiFimanager seleccione "Configure Wifi"
          </p>
        </div>
    </main>

    <script src="assets/js/sidebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS.load('particles-js', 'assets/particles.json', function(){
            console.log('particles.json loaded...');
        });
    </script>
    <script>
        const Cards = document.querySelectorAll('.instrucciones-card');
        
        Cards.forEach(card =>{
            card.addEventListener('click', ()=>{
              card.classList.toggle('active');
            })
        })
    </script>
</body>
</html>