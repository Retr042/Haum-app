document.addEventListener('DOMContentLoaded', () => {
    const selectUser = document.getElementById('select_user');
    const selectRoom = document.getElementById('select_room');

    // Cargar Usuarios
    if (selectUser) {
        fetch("php/leer_usuario.php")
            .then(res => res.json())
            .then(resp => {
                let options = `<option value="">Seleccione Usuario</option>`;
                resp.forEach(user => {
                    options += `<option value="${user.user}">${user.name}</option>`;
                });
                selectUser.innerHTML = options;
            });
    }

    // Cargar Habitaciones
    if (selectRoom) {
        fetch("php/leer_habitacion.php")
            .then(res => res.json())
            .then(resp => {
                let options = `<option value="">Seleccione Habitación</option>`;
                resp.forEach(room => {
                    options += `<option value="${room.lugar}">${room.nombre}</option>`;
                });
                selectRoom.innerHTML = options;
            });
    }
});