let timeoutActualizacion;
let colorPicker;

document.addEventListener('DOMContentLoaded', () => {
    colorPicker = new iro.ColorPicker("#picker_container", {
        width: window.innerWidth < 768 ? 240 : 320,
        color: "#fff",
        layout: [
            { component: iro.ui.Wheel },
            { component: iro.ui.Slider, options: { sliderType: 'value' } }
        ]
    });

    cargarTiras();
    configurarEventos();
    configurarModales();
});

async function cargarTiras() {
    try {
        const response = await fetch("php/RGB_Endpoints/get_Full_rgb.php");
        const json = await response.json();
        const select = document.getElementById("select_rgb");
        select.innerHTML = `<option value="">Seleccione habitación...</option>`;

        if (json.Success) {
            json.Data.forEach(tira => {
                const opt = document.createElement("option");
                opt.value = tira.id_rgb;
                opt.textContent = tira.nombre_lugar;
                opt.dataset.r = tira.r; opt.dataset.g = tira.g; opt.dataset.b = tira.b; opt.dataset.e = tira.estado;
                select.appendChild(opt);
            });
        }
    } catch (e) { console.error(e); }
}

function configurarEventos() {
    const select = document.getElementById("select_rgb");
    const btnPower = document.getElementById('btn_power');

    select.onchange = () => {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) return;
        colorPicker.color.set({ r: parseInt(opt.dataset.r), g: parseInt(opt.dataset.g), b: parseInt(opt.dataset.b) });
        actualizarUIEstado(opt.dataset.e);
    };

    colorPicker.on(['color:input', 'color:change'], function(color) {
        const { r, g, b } = color.rgb;
        document.getElementById("txt_rojo").textContent = r;
        document.getElementById("txt_verde").textContent = g;
        document.getElementById("txt_azul").textContent = b;
        
        actualizarPreview(r, g, b);
        
        clearTimeout(timeoutActualizacion);
        timeoutActualizacion = setTimeout(() => enviarActualizacion(r, g, b), 400);
    });

    btnPower.onclick = () => {
        if (!select.value) return;
        const estaEncendido = btnPower.classList.contains('on');
        actualizarUIEstado(estaEncendido ? 0 : 1);
        const { r, g, b } = colorPicker.color.rgb;
        enviarActualizacion(r, g, b);
    };
}

function actualizarUIEstado(e) {
    const btn = document.getElementById('btn_power');
    const panel = document.querySelector('.management-bar');
    
    if (e == 1) {
        btn.className = 'power-btn on';
        const { r, g, b } = colorPicker.color.rgb;
        actualizarPreview(r, g, b); // Restaurar Neón
    } else {
        btn.className = 'power-btn off';
        panel.style.borderColor = 'rgba(255,255,255,0.1)';
        panel.style.boxShadow = 'none';
        document.getElementById("color_preview").style.boxShadow = 'none';
    }
}

function actualizarPreview(r, g, b) {
    if (document.getElementById('btn_power').classList.contains('off')) return;

    const color = `rgb(${r}, ${g}, ${b})`;
    const glow = `rgba(${r}, ${g}, ${b}, 0.4)`;
    
    // Brillo en la CAJA DE MANDO
    const panel = document.querySelector('.management-bar');
    panel.style.borderColor = color;
    panel.style.boxShadow = `0 0 25px ${glow}, inset 0 0 10px rgba(${r}, ${g}, ${b}, 0.1)`;

    // Brillo en Título y Preview
    document.querySelector('.header-led h1').style.textShadow = `0 0 20px ${color}`;
    const cp = document.getElementById("color_preview");
    cp.style.backgroundColor = color;
    cp.style.boxShadow = `0 0 30px ${color}`;
    cp.style.borderColor = color;
}

// --- CRUD ---
function configurarModales() {
    document.getElementById('openAdd').onclick = () => document.getElementById('modalAdd').style.display = 'flex';
    document.getElementById('openEdit').onclick = () => {
        if(!document.getElementById("select_rgb").value) return alert("Selecciona habitación");
        document.getElementById('modalEdit').style.display = 'flex';
    };
}

function cerrarModales() { document.querySelectorAll('.modal-overlay').forEach(m => m.style.display = 'none'); }

async function ejecutarAdd() {
    const n = document.getElementById('nuevoNombreAdd').value;
    if(!n) return;
    const res = await fetch("php/RGB_Endpoints/create_rgb.php", { method: 'POST', body: JSON.stringify({ nombre: n }) });
    const json = await res.json();
    if(json.Success) { cerrarModales(); cargarTiras(); }
}

async function ejecutarEdit() {
    const id = document.getElementById("select_rgb").value;
    const n = document.getElementById('nuevoNombreEdit').value;
    if(!n) return;
    const res = await fetch("php/RGB_Endpoints/edit_rgb.php", { method: 'POST', body: JSON.stringify({ id_rgb: id, nuevo_nombre: n }) });
    const json = await res.json();
    if(json.Success) { cerrarModales(); cargarTiras(); }
}

async function eliminarTira() {
    const id = document.getElementById("select_rgb").value;
    if(!id || !confirm("¿Eliminar?")) return;
    const res = await fetch("php/RGB_Endpoints/delete_rgb.php", { method: 'POST', body: JSON.stringify({ id_rgb: id }) });
    const json = await res.json();
    if(json.Success) cargarTiras();
}

async function enviarActualizacion(r, g, b) {
    const id = document.getElementById("select_rgb").value;
    if (!id) return;
    const estado = document.getElementById('btn_power').classList.contains('on') ? 1 : 0;
    try {
        await fetch("php/RGB_Endpoints/update_colors.php", {
            method: 'POST',
            body: JSON.stringify({ id_rgb: parseInt(id), r, g, b, estado })
        });
    } catch (e) { console.error(e); }
}