<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS -->
    <link rel="stylesheet" href="/rodrigoreyes10/assets/css/login.css">

    <title>Inicio Sesión</title>
</head>
<body>
<div id="particles-js"></div>
    <div class="form-container">

    <div class="label-container">

        <h1 class="Haum">Haum</h1>

        <!-- SLIDER -->
        <div class="auth-wrapper">
            <div class="auth-slider" id="authSlider">

                <!-- FORM LOGIN -->
                <form id="loginForm" class="form form-login">
                    <input
                        type="text"
                        name="txt_user"
                        class="login-box form-label"
                        placeholder="Usuario"
                        required>

                    <input
                        type="password"
                        name="txt_pswd"
                        class="login-box form-label"
                        placeholder="Contraseña"
                        required>

                    <button
                        type="submit"
                        class="login-btn form-label">
                        Iniciar Sesión
                    </button>

                    <p class="form-label">
                        ¿No eres miembro de tu hogar Haum?
                    </p>

                    <button
                        type="button"
                        id="goRegister"
                        class="register-btn form-label">
                        Registrarse
                    </button>
                </form>

                <!-- FORM REGISTER -->
                <form class="form form-register" id="registerForm">
                    <input
                        type="text"
                        name="reg_user"
                        class="login-box form-label"
                        placeholder="Usuario"
                        required>

                    <input
                        type="text"
                        name="reg_name"
                        class="login-box form-label"
                        placeholder="Nombre">
                    
                    <input
                        type="text"
                        name="reg_surname"
                        class="login-box form-label"
                        placeholder="Apellidos">

                    <input
                        type="password"
                        name="reg_pswd"
                        class="login-box form-label"
                        placeholder="Contraseña"
                        required>

                    <input
                        type="email"
                        name="reg_email"
                        class="login-box form-label"
                        placeholder="Correo"
                        required>

                    <input
                        type="number"
                        name="reg_tel"
                        class="login-box form-label"
                        placeholder="Telefono">

                    <button
                        type="submit"
                        class="login-btn form-label">
                        Crear cuenta
                    </button>

                    <button
                        type="button"
                        id="goLogin"
                        class="register-btn form-label">
                        Volver a iniciar sesión
                    </button>
                </form>

            </div>
        </div>

    </div>

</div>
<!-- Scripts de funcionamiento (Fetch y animacion) -->
 <script>
const slider = document.getElementById('authSlider');
const wrapper = document.querySelector('.auth-wrapper');
const goRegister = document.getElementById('goRegister');
const goLogin = document.getElementById('goLogin');

// Formularios individuales
const loginForm = document.querySelector('.form-login');
const registerForm = document.querySelector('.form-register');

const title = document.querySelector('.Haum');
//ajustar la altura
function adjustHeight(form) {
    const height = form.offsetHeight;
    wrapper.style.height = height + 'px';
}


window.addEventListener('load', () => {
    adjustHeight(loginForm);
});

goRegister.addEventListener('click', () => {
    slider.style.transform = 'translateX(-50%)';
    adjustHeight(registerForm); 


    title.classList.add('small'); //cambiamos la clase 
});

goLogin.addEventListener('click', () => {
    slider.style.transform = 'translateX(0%)';
    adjustHeight(loginForm);
    
    // quitamos la clase para que vuelva a su tamaño original
    title.classList.remove('small');
});
</script>

<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
    particlesJS.load('particles-js', '/rodrigoreyes10/assets/particles.json', function(){
    console.log('particles.json loaded...');
    });
</script>
<script>
    //Conectar al API /login
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault(); // Evita que la página se recargue

    const formData = new FormData(e.target);

    try {
        const response = await fetch('/rodrigoreyes10/php/login_endpoint.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Animación de salida
            document.querySelector('.label-container').style.opacity = '0';
            setTimeout(() => {
                window.location.href = '/rodrigoreyes10/inicio.php';
            }, 500);
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error("Error:", error);
        alert("Hubo un problema al conectar con el servidor.");
    }
});
</script>
<script>
    //Conectar al API /register
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    try {
        const response = await fetch('/rodrigoreyes10/php/register_endpoint.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            alert(data.message);
            //regresa al login automáticamente después del registro
            goLogin.click(); 
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error("Error:", error);
        console.log('data: ', formData);
        alert("Error en el servidor al intentar registrar.");
    }
});
</script>
</body>
</html>
