<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/sidebar.css"> <!--El CSS de mi barra-->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'><!--link hacia los iconos usados en la barra-->

    <link rel="stylesheet" href="assets/css/particles.css">
    <link rel="stylesheet" href="assets/css/editar.css">
</head>
<body>

 <?php
 include('php/bd.php');
 //$cnx = mysqli_connect("localhost", "root", "", "rodrigoreyes");

 $propietario = $_GET['id_usuario'];
 $tarjeta = $_GET['id_tarjeta'];

 ?>  
 
 <div id="particles-js">  
    <div class="infotext">

    <div class="row d-flex justify-content-center col-12 text-white font-italic" >
    <form action="sp_editar.php" method="post">
        <table class="table table-bordered table-striped" border="10">
            <tr>
                Actualizar Datos de Usuario:
            </tr>
            <tr>
                <td>Propietario:</td>
                <td><input type="text" name="propietario" id="" value="<?=$propietario?>" readonly></td>
            </tr>
            <tr>
                <td> Tarjeta Actual:</td>
            <td><input type="text" name="tarjeta" id="" value="<?=$tarjeta?>" placeholder="Presente Tarjeta" readonly></td>
            </tr>

            <tr>
                <td> Nueva Tarjeta:</td>
            <td><input type="text" name="newtarjeta" id="input_card" value="<?=$tarjeta?>" placeholder="Presente Tarjeta" ></td>
            </tr>

            <tr>
                <td>Nombre:</td>
                <td><input type="text" name="nombre" id="" value=""></td>
            </tr>
            <tr>
                <td>Apellidos</td>
                <td><input type="text" name="apellidos" id="" value=""></td>
            </tr>
            <tr>
                <td>Contraseña:</td>
                <td><input type="password" name="pswd" id="" value=""></td>
            </tr>
            <tr>
                <td>Correo:</td>
                <td><input type="text" name="correo" id="" value=""></td>
            </tr>
            <tr>
                <td>Telefono: </td>
                <td><input type="text" name="telefono" id="" value=""></td>
            </tr>
            
            <tr>
            <td><input type="submit" value="Actualizar" class="btn btn-outline-primary" onclick="return confirm('¿Estas seguro de haber completado tu registros?');"></td>
            <td><a class="btn btn-outline-danger" href="puerta.php" onclick="return confirm('Los datos se perderan');">Cancelar</a></td>
        </tr>
        </table>


    </form>
    </div>
  </div>
</div>

<script src="assets/js/sidebar.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<script>
    particlesJS.load('particles-js', 'assets/particles.json', function(){
        console.log('particles.json loaded...');
                 });
</script>
<script>
function actualizarUID() {
  fetch('php/obtener_uid.php')  // Este archivo PHP devuelve el UID actual
    .then(response => response.json())
    .then(data => {
      if (data.uid) {
        document.getElementById('input_card').value = data.uid;  // Rellena el input con el UID
      }
    })
    .catch(error => {
      console.error('Error al obtener el UID:', error);
    });
}

// Llama a la función cada 2 segundos para verificar si hay un nuevo UID
setInterval(actualizarUID, 2000);
</script>
</body>
</html>