document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalAcceso'); // El ID que pusimos en el HTML nuevo
    const btnAbrir = document.getElementById('btn-abrir-ventana');
    const btnCerrar = document.getElementById('btn-cerrar-ventana');
    const btnCerrarX = document.querySelector('.close-modal');

    if (btnAbrir && modal) {
        btnAbrir.onclick = () => modal.style.display = 'flex';
    }

    const ocultarModal = () => { if (modal) modal.style.display = 'none'; };

    if (btnCerrar) btnCerrar.onclick = ocultarModal;
    if (btnCerrarX) btnCerrarX.onclick = ocultarModal;

    window.onclick = (event) => {
        if (event.target == modal) ocultarModal();
    };
});