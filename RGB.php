<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css2?family=Michroma&family=Orbitron:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/rgb.css">
    <script src="https://cdn.jsdelivr.net/npm/@jaames/iro@5"></script>
    <title>🌈 Haum - Control RGB 🌈</title>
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
            <li class="list-item active"><a href="RGB.php"><i class='bx bx-adjust'></i><span class="link-name">RGB</span></a></li>
            <li class="list-item"><a href="puerta.php"><i class='bx bx-user-circle'></i><span class="link-name">Puertas</span></a></li>
            <li class="list-item"><a href="contacto.php"><i class='bx bx-world'></i><span class="link-name">Contacto</span></a></li>
            <li class="list-item"><a href="php/cerrar_sesion.php" onclick="return confirm('¿Cerrar sesión?');"><i class='bx bx-log-out'></i><span class="link-name">Salir</span></a></li>
        </ul>
    </nav>
    
    <main class="infotext">
    <header class="header-led">
        <h1>L E D</h1>
        <div class="management-bar">
            <div class="top-controls">
                <select id="select_rgb" class="select-futurista">
                    <option value="">Cargando luces...</option>
                </select>
                <button id="btn_power" class="power-btn off"><i class='bx bx-power-off'></i></button>
                
                <div class="crud-actions">
                    <button class="btn-icon" id="openAdd" title="Agregar"><i class='bx bx-plus-circle'></i></button>
                    <button class="btn-icon" id="openEdit" title="Editar"><i class='bx bx-edit-alt'></i></button>
                    <button class="btn-icon btn-danger" onclick="eliminarTira()" title="Eliminar"><i class='bx bx-trash'></i></button>
                </div>
            </div>

            <section class="control-central">
                <div id="picker_container"></div>
                <div class="values-display">
                    <div class="val-box red">R: <span id="txt_rojo">0</span></div>
                    <div class="val-box green">G: <span id="txt_verde">0</span></div>
                    <div class="val-box blue">B: <span id="txt_azul">0</span></div>
                </div>
            </section>

            <div class="color-preview" id="color_preview">
                <span>SISTEMA ACTIVO</span>
            </div>
        </div>
    </header>
</main>

    <div id="modalAdd" class="modal-overlay">
        <div class="modal-content-futurista">
            <h3>Nueva Tira LED</h3>
            <input type="text" id="nuevoNombreAdd" class="input-futurista" placeholder="Nombre (ej: Cocina)">
            <div class="modal-buttons">
                <button class="btn-save" onclick="ejecutarAdd()">Guardar</button>
                <button class="btn-cancel" onclick="cerrarModales()">Cancelar</button>
            </div>
        </div>
    </div>

    <div id="modalEdit" class="modal-overlay">
        <div class="modal-content-futurista">
            <h3>Editar Nombre</h3>
            <input type="text" id="nuevoNombreEdit" class="input-futurista" placeholder="Nuevo nombre">
            <div class="modal-buttons">
                <button class="btn-save" onclick="ejecutarEdit()">Actualizar</button>
                <button class="btn-cancel" onclick="cerrarModales()">Cancelar</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/rgb.js"></script>
    <script>
        particlesJS.load('particles-js', 'assets/particles.json');
    </script>
</body>
</html>