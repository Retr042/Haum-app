<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="assets/css/sidebar.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/puerta.css">
    <title>🏡 Accesos Haum 🏡</title>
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
            <li class="list-item active"><a href="puerta.php"><i class='bx bx-user-circle'></i><span class="link-name">Puertas</span></a></li>
            <li class="list-item"><a href="contacto.php"><i class='bx bx-world'></i><span class="link-name">Contacto</span></a></li>
            <li class="list-item"><a href="php/cerrar_sesion.php" onclick="return confirm('¿Cerrar sesión?');"><i class='bx bx-log-out'></i><span class="link-name">Salir</span></a></li>
        </ul>
    </nav>

    <main class="infotext">
        <header class="header-section">
            <div class="user-avatar-container">
                <img src="assets/img/img_user.png" alt="Usuario" class="user-img">
            </div>
            <button id="btn-abrir-ventana" class="btn-futurista btn-new">
                <i class='bx bx-plus-circle'></i> Añadir nuevo acceso
            </button>
        </header>

        <section class="table-container" id="customers_table">
            <div class="table__header">
                <h1 class="table-title">Accesos Registrados</h1>
                <div class="search-box">
                    <input type="search" placeholder="Buscar usuario...">
                    <i class='bx bx-search' id="LUPA"></i>
                </div>
            </div>
            <div class="table__body">
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Tarjeta</th>
                            <th>Habitaciones</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                          include('php/bd.php');
                          $sql = "SELECT id_tarjeta, id_usuario FROM usuario_tarjeta ORDER BY id_tarjeta DESC";
                          $rta = mysqli_query($Conexion, $sql);
                          if ($rta) {
                              while ($mostrar = mysqli_fetch_assoc($rta)) {
                        ?>
                        <tr>
                            <td data-label="Usuario"><?php echo htmlspecialchars($mostrar['id_usuario']); ?></td>
                            <td data-label="Tarjeta"><span class="badge-card"><?php echo htmlspecialchars($mostrar['id_tarjeta']); ?></span></td>
                            <td data-label="Habitaciones">
                                <select id="select_habitacion_<?php echo $mostrar['id_usuario']; ?>" class="select-futurista-table select-habitacion" data-usuario="<?php echo $mostrar['id_usuario']; ?>">
                                </select>
                            </td>
                            <td data-label="Opciones" class="actions-cell">
                                <button class="btn-icon edit" onclick="abrirEdicion('<?=$mostrar['id_usuario']?>', '<?=$mostrar['id_tarjeta']?>')">
                                    <i class='bx bx-edit-alt'></i></button>                       
                                <button class="btn-icon delete btn-eliminar-acceso" data-usuario="<?php echo $mostrar['id_usuario']; ?>"><i class='bx bx-trash'></i></button>
                            </td>
                        </tr>
                        <?php } } else { echo "<tr><td colspan='4'>No se encontraron registros.</td></tr>"; }
                        mysqli_close($Conexion); ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <div id="modalAcceso" class="modal-overlay">
        <div class="modal-content-futurista">
            <div class="modal-header">
                <h3>Nuevo Acceso</h3>
                <span class="close-modal">&times;</span>
            </div>
            <div class="modal-body">
                <p class="desc-text">Seleccione usuario, habitación y presente su tarjeta.</p>
                <div class="form-grid">
                    <div class="input-group">
                        <label>Usuario</label>
                        <select id="select_user" class="select-futurista"></select>
                    </div>
                    <div class="input-group">
                        <label>Habitación</label>
                        <select id="select_room" class="select-futurista"></select>
                    </div>
                    <div class="input-group">
                        <label>Tarjeta</label>
                        <input type="text" id="input_card" class="input-futurista" placeholder="Esperando..." readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn-save btn-success-action">Registrar</button>
                    <button id="btn-cerrar-ventana" class="btn-cancel">Cancelar</button>
                </div>
                <div class="modal-links">
                    <a href="javascript:void(0)" onclick="abrirNuevaCerradura()" class="link-f">Nueva Cerradura</a>
                </div>
            </div>
        </div>
    </div>

    
    <div id="modalEditar" class="modal-overlay">
    <div class="modal-content-futurista">
        <div class="modal-header">
            <h3>Actualizar Usuario</h3>
            <span class="close-modal" id="closeXEdit">&times;</span>
        </div>
        <form action="sp_editar.php" method="post" id="formEditar">
            <div class="form-grid">
                <div class="input-group">
                    <label>Propietario (ID)</label>
                    <input type="text" name="propietario" id="edit_propietario" class="input-futurista" readonly>
                </div>
                <div class="input-group">
                    <label>Tarjeta Actual</label>
                    <input type="text" name="tarjeta" id="edit_tarjeta_actual" class="input-futurista" readonly>
                </div>
                <div class="input-group">
                    <label>Nueva Tarjeta (Detectar)</label>
                    <input type="text" name="newtarjeta" id="edit_input_card" class="input-futurista">
                </div>
                <div class="input-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" id="edit_nombre" class="input-futurista">
                </div>
                <div class="input-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" id="edit_apellidos" class="input-futurista">
                </div>
                <div class="input-group">
                    <label>Correo</label>
                    <input type="email" name="correo" id="edit_correo" class="input-futurista">
                </div>
                <div class="input-group">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" id="edit_telefono" class="input-futurista">
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-save" onclick="return confirm('¿Actualizar datos?');">Actualizar</button>
                <button type="button" class="btn-cancel" id="btnCerrarEdit">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalChapa" class="modal-overlay">
    <div class="modal-content-futurista">
        <div class="modal-header">
            <h3><i class='bx bx-lock-open-alt'></i> Nueva Cerradura</h3>
            <span class="close-modal" id="closeXChapa">&times;</span>
        </div>
        <form action="sp_insert_hab.php" method="post">
            <div class="modal-body">
                <p class="desc-text">Registra una nueva habitación o área de acceso.</p>
                <div class="form-grid">
                    <div class="input-group">
                        <label>ID de Cerradura</label>
                        <input type="text" name="iden" class="input-futurista" placeholder="Ej: CH-101" required>
                    </div>
                    <div class="input-group">
                        <label>Nombre del Lugar</label>
                        <input type="text" name="habit" class="input-futurista" placeholder="Ej: Sala de Juntas" required>
                    </div>
                    <div class="input-group">
                        <label>Descripción</label>
                        <input type="text" name="desc" class="input-futurista" placeholder="Detalles de ubicación...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-save">Guardar</button>
                <button type="button" class="btn-cancel" id="btnCerrarChapa">Cancelar</button>
            </div>
        </form>
    </div>
</div>

    <script src="assets/js/sidebar.js"></script>
    <script src="assets/js/puerta.js"></script>
    <script src="assets/js/registro.js"></script>
    <script src="assets/js/usuario.js"></script>
    <script src="assets/js/tabla.js"></script> 
    <script src="assets/js/select_habitacion.js"></script> 
    <script src="assets/js/cargar_lugares.js"></script>
    <script src="assets/js/eliminar_acceso.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

    <script>
        // --- Control del Modal ---
        const modal = document.getElementById("modalAcceso");
        const btnAbrir = document.getElementById("btn-abrir-ventana");
        const btnCerrar = document.getElementById("btn-cerrar-ventana");
        const spanX = document.querySelector(".close-modal");

        btnAbrir.onclick = () => { modal.style.display = "flex"; }
        btnCerrar.onclick = () => { modal.style.display = "none"; }
        if(spanX) spanX.onclick = () => { modal.style.display = "none"; }
        
        // Cerrar si hacen clic fuera del cuadro de cristal
        window.onclick = (e) => { 
            if (e.target == modal) modal.style.display = "none"; 
        }

        // --- Registro de Nuevo Acceso (AJAX) ---
        document.querySelector('.btn-success-action').addEventListener('click', function() {
            let usuario = document.getElementById('select_user').value;
            let habitacion = document.getElementById('select_room').value;
            let tarjeta = document.getElementById('input_card').value;

            if (usuario && habitacion && tarjeta) {
                fetch('php/nuevo_registro.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({usuario, habitacion, tarjeta})
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Registro exitoso');
                        location.reload();
                    } else {
                        alert('Error o Registros Completados');
                        location.reload();
                    }
                })
                .catch(() => alert('Hubo un error al registrar'));
            } else {
                alert('Por favor complete todos los campos');
            }
        });

        // --- Lectura de Tarjeta en Tiempo Real (Polling) ---
        function actualizarUID() {
            fetch('php/obtener_uid.php')
                .then(response => response.json())
                .then(data => {
                 if (data.uid) {
                        // Rellena el input de nuevo acceso
                        if(document.getElementById('input_card')) 
                         document.getElementById('input_card').value = data.uid;
                
                        // Rellena el input de edición si el modal está abierto
                        if(modalEdit.style.display === 'flex')
                            document.getElementById('edit_input_card').value = data.uid;
                    }
                });
        }
        setInterval(actualizarUID, 2000);

        // --- Inicialización de Partículas ---
        particlesJS.load('particles-js', 'assets/particles.json');
    </script>


    <script>
            const modalEdit = document.getElementById('modalEditar');

        function abrirEdicion(usuario, tarjeta) {
            document.getElementById('edit_propietario').value = usuario;
            document.getElementById('edit_tarjeta_actual').value = tarjeta;

            fetch(`php/leer_usuario_individual.php?usuario=${usuario}`)
                .then(res => res.json())
                .then(data => {
                    if(!data.Error) {
                        document.getElementById('edit_nombre').value = data.Nombre; 
                        document.getElementById('edit_apellidos').value = data.Apellidos;
                        document.getElementById('edit_correo').value = data.Correo;
                        document.getElementById('edit_telefono').value = data.Telefono; 
        // Importante: No llenamos edit_input_card aquí para que solo cambie si el lector detecta algo
        document.getElementById('edit_input_card').value = ""; 
        document.getElementById('modalEditar').style.display = 'flex';
                    } else {
                        alert(data.Error);
                    }
                });
            }

                // Cerrar modal de edición
                    document.getElementById('btnCerrarEdit').onclick = () => modalEdit.style.display = 'none';
                    document.getElementById('closeXEdit').onclick = () => modalEdit.style.display = 'none';
    </script>

    <script>
        const modalChapa = document.getElementById('modalChapa');

                function abrirNuevaCerradura() {
                    // Cerramos el modal de "Nuevo Acceso" si está abierto
                    document.getElementById('modalAcceso').style.display = 'none';
                    // Abrimos el de "Nueva Cerradura"
                    modalChapa.style.display = 'flex';
                }

                // Eventos para cerrar el modal de Chapa
                document.getElementById('btnCerrarChapa').onclick = () => modalChapa.style.display = 'none';
                document.getElementById('closeXChapa').onclick = () => modalChapa.style.display = 'none';

                // Cerrar al hacer clic fuera del modal
                window.addEventListener('click', (e) => {
                    if (e.target == modalChapa) modalChapa.style.display = 'none';
                });
    </script>
</body>
</html>