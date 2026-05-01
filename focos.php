<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/focos.css">

    <title>💡 Control de Iluminación 💡</title>
</head>
<body>

    <div id="particles-js"></div>

    <nav class="sidebar">
        <div class="logo-menu">
            <h2 class="logo">Haum</h2>
            <i class='toggle-btn'>H</i>
        </div>
        <ul class="list">
            <li class="list-item"><a href="inicio.php"><i class='bx bx-home-smile'></i><span class="link-name" style="--i:1;">Home</span></a></li>
            <li class="list-item active"><a href="focos.php"><i class='bx bx-bulb'></i><span class="link-name" style="--i:2;">Luces</span></a></li>
            <li class="list-item"><a href="RGB.php"><i class='bx bx-adjust'></i><span class="link-name" style="--i:3;">RGB</span></a></li>
            <li class="list-item"><a href="puerta.php"><i class='bx bx-user-circle'></i><span class="link-name" style="--i:4;">Puertas</span></a></li>
            <li class="list-item"><a href="contacto.php"><i class='bx bx-world'></i><span class="link-name" style="--i:5;">Contacto</span></a></li>
            <li class="list-item"><a href="php/cerrar_sesion.php" onclick="return confirm('¿Cerrar sesión?');"><i class='bx bx-log-out'></i><span class="link-name" style="--i:6;">Salir</span></a></li>
        </ul>
    </nav>

    <main class="infotext">
        <header class="header-section">
            <h1 class="main-title">💡 Iluminación</h1>
        </header>

        <section class="control-card">
            <div class="input-group">
                <label class="label-futurista">Selecciona un dispositivo:</label>
                <select id="select_foco" class="select-futurista"></select>
            </div>

            <div id="div_imgFoco" class="foco-preview-container"></div>

            <div id="Botones" class="botones-container">
                <button class="btn-futurista btn-edit" id="openEditModal">
                    <i class='bx bx-edit-alt'></i> Editar
                </button>
                <button class="btn-futurista btn-new" id="openNewModal">
                    <i class='bx bx-plus'></i> Nuevo
                </button>
                <button type="button" id="deleteButton" class="btn-futurista btn-delete">
                    <i class='bx bx-trash'></i> Eliminar
                </button>
            </div>
        </section>
    </main>

    <div id="editModal" class="modal-overlay">
        <div class="modal-content-futurista">
            <div class="modal-header">
                <h3>Editar Foco</h3>
                <span class="close-modal" onclick="closeModal('editModal')">&times;</span>
            </div>
            <form id="editFocoForm">
                <div class="input-group">
                    <label class="label-futurista">Nuevo Nombre</label>
                    <input type="text" id="newFocoName" class="input-futurista" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancelar</button>
                    <button type="submit" class="btn-save">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="newModal" class="modal-overlay">
        <div class="modal-content-futurista">
            <div class="modal-header">
                <h3>Nuevo Dispositivo</h3>
                <span class="close-modal" onclick="closeModal('newModal')">&times;</span>
            </div>
            <form action="sp_newfoco.php" method="post" onsubmit="return confirm('¿Registrar dispositivo?');">
                <div class="input-group">
                    <label class="label-futurista">Nombre del Dispositivo</label>
                    <input type="text" name="foco" class="input-futurista" placeholder="Ej. Foco Sala" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('newModal')">Cancelar</button>
                    <button type="submit" class="btn-save">Registrar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/foco.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
    <script>
        particlesJS.load('particles-js', 'assets/particles.json');
        
        // Funciones de control de modales
        const openEdit = document.getElementById("openEditModal");
        const openNew = document.getElementById("openNewModal");

        openEdit.onclick = () => document.getElementById("editModal").style.display = "flex";
        openNew.onclick = () => document.getElementById("newModal").style.display = "flex";

        function closeModal(id) {
            document.getElementById(id).style.display = "none";
        }

        window.onclick = (event) => {
            if (event.target.classList.contains('modal-overlay')) {
                event.target.style.display = "none";
            }
        }
    </script>
</body>
</html>