document.addEventListener('DOMContentLoaded', () => {
    fetch("php/habitaciones.php")
        .then(res => res.json())
        .then(resp => {
            const selects = document.querySelectorAll(".select-habitacion");
            let options = `<option value="">Seleccione Habitación</option>`;
            resp.forEach(room => {
                options += `<option value="${room.lugar}">${room.nombre}</option>`;
            });

            selects.forEach(sel => {
                sel.innerHTML = options;
                
                // Evento de cambio
                sel.addEventListener('change', function() {
                    console.log("Habitación seleccionada:", this.value, "para usuario:", this.dataset.usuario);
                });
            });
        })
        .catch(err => console.error("Error cargando habitaciones de tabla:", err));
});