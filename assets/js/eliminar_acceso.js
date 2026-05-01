function eliminarAccesoSeleccionado(boton) {
    // Verificar si el botón ya está en proceso
    if (boton.dataset.eliminando === 'true') return;
    boton.dataset.eliminando = 'true';

    const userId = boton.getAttribute('data-usuario');
    const selectElement = boton.closest('tr').querySelector('.select-habitacion');

    if (!selectElement) {
        alert('Error: No se encontró el selector de lugares');
        boton.dataset.eliminando = 'false';
        return;
    }

    if (selectElement.value === 'todos' || selectElement.value === '') {
        alert('Por favor, seleccione un acceso específico para eliminar');
        boton.dataset.eliminando = 'false';
        return;
    }

    const lugarNombre = selectElement.options[selectElement.selectedIndex].text;

    if (!confirm(`¿Está seguro que desea eliminar el acceso a "${lugarNombre}" para este usuario?`)) {
        boton.dataset.eliminando = 'false';
        return;
    }

    boton.disabled = true;
    const originalText = boton.innerHTML;
    boton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Eliminando...';

    const formData = new FormData();
    formData.append('id_usuario', userId);
    formData.append('id_lugar', selectElement.value);

    fetch('php/eliminar_acceso.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Acceso eliminado correctamente');
            cargarLugares(userId, selectElement);

            if (selectElement.options.length <= 2) {
                location.reload();
            }
        } else {
            alert('Error al eliminar el acceso: ' + (data.error || 'Error desconocido'));
        }
    })
    .catch(error => {
        alert('Error al procesar la solicitud: ' + error.message);
    })
    .finally(() => {
        boton.disabled = false;
        boton.innerHTML = originalText;
        boton.dataset.eliminando = 'false'; // resetear flag
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const botonesEliminar = document.querySelectorAll('.btn-eliminar-acceso');

    botonesEliminar.forEach(boton => {
        // Remover listeners previos por si acaso
        boton.replaceWith(boton.cloneNode(true));
    });

    const nuevosBotones = document.querySelectorAll('.btn-eliminar-acceso');
    nuevosBotones.forEach(boton => {
        boton.addEventListener('click', function(e) {
            e.preventDefault();
            eliminarAccesoSeleccionado(this);
        });
    });

    const selects = document.querySelectorAll('.select-habitacion');
    selects.forEach(select => {
        select.addEventListener('change', function(e) {
            const botonEliminar = e.target.closest('tr').querySelector('.btn-eliminar-acceso');
            if (botonEliminar) {
                botonEliminar.disabled = (e.target.value === 'todos');
            }
        });
    });
});
