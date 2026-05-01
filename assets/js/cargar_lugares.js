// assets/js/cargar_lugares.js
document.addEventListener('DOMContentLoaded', function() {
    // Obtener todos los selects de lugares
    const selects = document.querySelectorAll('.select-habitacion');
    
    // Para cada select, cargar sus lugares correspondientes
    selects.forEach(select => {
        const userId = select.getAttribute('data-usuario');
        cargarLugares(userId, select);
    });
});

function cargarLugares(userId, selectElement) {
    // Mostrar estado de carga
    selectElement.innerHTML = '<option>Cargando...</option>';
    
    fetch(`php/obtener_lugares.php?id_usuario=${encodeURIComponent(userId)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
        })
        .then(data => {
            // Limpiar el select
            selectElement.innerHTML = '';
            
            if (data.length === 0) {
                // Si no hay lugares asignados
                const noAccesoOption = document.createElement('option');
                noAccesoOption.value = '';
                noAccesoOption.textContent = 'Sin accesos asignados';
                selectElement.appendChild(noAccesoOption);
                return;
            }
            
            // Agregar los lugares como opciones
            data.forEach(lugar => {
                const option = document.createElement('option');
                option.value = lugar.id;
                option.textContent = lugar.nombre;
                selectElement.appendChild(option);
            });
            
            // Si hay múltiples lugares, agregar opción para ver todos
            if (data.length > 1) {
                const verTodosOption = document.createElement('option');
                verTodosOption.value = 'todos';
                verTodosOption.textContent = 'Ver todos los accesos';
                selectElement.insertBefore(verTodosOption, selectElement.firstChild);
                selectElement.value = 'todos'; // Seleccionar "Ver todos" por defecto
            }
        })
        .catch(error => {
            console.error('Error al cargar lugares:', error);
            selectElement.innerHTML = '<option value="">Error al cargar accesos</option>';
        });
}

// Agregar evento change para manejar la opción "Ver todos"
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('select-habitacion')) {
        if (e.target.value === 'todos') {
            // Mostrar todos los lugares en una lista o modal
            const userId = e.target.getAttribute('data-usuario');
            mostrarTodosLosLugares(userId);
        }
    }
});

function mostrarTodosLosLugares(userId) {
    fetch(`php/obtener_lugares.php?id_usuario=${encodeURIComponent(userId)}`)
        .then(response => response.json())
        .then(data => {
            // Crear una lista formateada de todos los lugares
            const lugares = data.map(lugar => lugar.nombre).join('\n- ');
            alert('Lugares con acceso:\n- ' + lugares);
            // Alternativamente, podrías mostrar esto en un modal de Bootstrap
        })
        .catch(error => {
            console.error('Error al cargar todos los lugares:', error);
            alert('Error al cargar la lista de lugares');
        });
}