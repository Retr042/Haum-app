document.addEventListener('DOMContentLoaded', () => {
    const selectFoco = document.getElementById('select_foco');
    const divImgFoco = document.getElementById('div_imgFoco');
    const editForm = document.getElementById('editFocoForm');
    const deleteBtn = document.getElementById('deleteButton');

    // --- Cargar lista de focos ---
    fetch("/rodrigoreyes10/php/leer_focos.php")
        .then(response => response.json())
        .then(resp => {
            let options = `<option value="">Seleccione un dispositivo</option>`;
            resp.forEach(foco => {
                options += `<option value="${foco.ID}">${foco.NAME}</option>`;
            });
            selectFoco.innerHTML = options;
        })
        .catch(err => console.error("Error cargando focos:", err));

   
    selectFoco.addEventListener('change', () => {
        const id = selectFoco.value; 
        if (!id) {
            divImgFoco.innerHTML = "";
            return;
        }
        actualizarImagenFoco(id);
    });

    // --- Click en imagen para encender/apagar ---
    divImgFoco.addEventListener('click', (e) => {
        
        if (!e.target.classList.contains('foco-img')) return;

        const id = selectFoco.value;
        if (!id) return;

        fetch(`/rodrigoreyes10/php/leer_focos_id.php?ID=${id}`)
            .then(res => res.json())
            .then(resp => {
                const currentState = resp[0].STATE;
                const newState = currentState === '1' ? '0' : '1';
                
                // Actualizar en base de datos
                fetch(`/rodrigoreyes10/php/actualizar_foco.php?ID=${id}&STATE=${newState}`)
                    .then(() => {
                        // Actualizar visualmente tras el éxito
                        renderizarImagen(newState);
                    })
                    .catch(err => console.error("Error al actualizar estado:", err));
            });
    });

    // API Endpoint de info de FOCOS
    function actualizarImagenFoco(id) {
        fetch(`/rodrigoreyes10/php/leer_focos_id.php?ID=${id}`)
            .then(res => res.json())
            .then(resp => {
                if (resp && resp.length > 0) {
                    renderizarImagen(resp[0].STATE);
                }
            })
            .catch(err => console.error("Error al leer datos del foco:", err));
    }

    function renderizarImagen(state) {
    const src = state === '1' ? 'assets/img/ON.png' : 'assets/img/OFF.png';
    const card = document.querySelector('.control-card'); // Seleccionamos la tarjeta
    
    divImgFoco.style.opacity = "0.5";
    
    setTimeout(() => {
        divImgFoco.innerHTML = `<img src="${src}" alt="Estado Foco" class="foco-img">`;
        divImgFoco.style.opacity = "1";

        //Si el estado es 1, añadimos la clase 'glow-active' a la card para la animacion 
        if (state === '1') {
            card.classList.add('glow-active');
        } else {
            card.classList.remove('glow-active');
        }
    }, 100);
}

    // --- Eliminar Foco ---
    deleteBtn.addEventListener('click', () => {
        const id = selectFoco.value;
        if (!id) return alert('Por favor, selecciona un foco primero.');
        
        if (!confirm('¿Estás seguro de que deseas eliminar este dispositivo?')) return;

        //API Endpoint para eliminar
        fetch(`/rodrigoreyes10/php/eliminar_foco.php?ID=${id}`)
            .then(res => res.json())
            .then(resp => {
                if (resp.success) {
                    alert('Dispositivo eliminado correctamente');
                    location.reload(); 
                } else {
                    alert('Error al eliminar: ' + (resp.message || 'Error desconocido'));
                }
            })
            .catch(err => console.error("Error en la petición de eliminación:", err));
    });

    // --- Guardar cambios al editar ---
    editForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const id = selectFoco.value;
    const nuevoNombre = document.getElementById('newFocoName').value;

    if (!id || !nuevoNombre) return alert('Datos incompletos');
        //API Endpoint para editar el nombre
    fetch(`/rodrigoreyes10/php/actualizar_nombre_foco.php?ID=${id}&NAME=${encodeURIComponent(nuevoNombre)}`)
        .then(res => {
            // Verificamos si la respuesta del servidor es OK antes de intentar leer el JSON
            if (!res.ok) throw new Error('Error en el servidor');
            return res.json();
        })
        .then(resp => {
            if (resp.success) {
                alert('Nombre actualizado con éxito');
                document.getElementById("editModal").style.display = "none";
                location.reload(); 
            } else {
                alert('El servidor no pudo actualizar el nombre');
            }
        })
        .catch(err => {
            console.error("Detalle del error:", err);
            if (!document.hidden) {
                alert('Error de comunicación con el servidor');
            }
        });
});
});