document.addEventListener('DOMContentLoaded', () => {
    const divPuertas = document.getElementById('div_puertas');
    if (!divPuertas) return;

    fetch("php/leer_tarjeta.php")
        .then(response => response.json())
        .then(resp => {
            let html = `<select name="select_puertas" id="select_puertas" class="select-futurista">`;
            html += `<option value="0" selected>Seleccione una opción...</option>`;
            resp.forEach(item => {
                html += `<option value="${item.UBICACION}">${item.UBICACION}</option>`;
            });
            html += `</select>`;
            divPuertas.innerHTML = html;

            // Escuchar cambios en el nuevo select creado
            document.getElementById('select_puertas').addEventListener('change', (e) => {
                const divImg = document.getElementById('div_imgPuertas');
                if (!divImg) return;
                
                divImg.innerHTML = `<img src="assets/img/puerta_cerrada.png" alt="Puerta" class="foco-img">`;
                
                divImg.onclick = () => {
                    console.log("Puerta presionada:", e.target.value);
                };
            });
        })
        .catch(err => console.error("Error en puertas:", err));
});