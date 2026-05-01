<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log In</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://fonts.googleapis.com/css?family=Oxygen:400,300,700' rel='stylesheet' type='text/css'>
   <link href='https://fonts.googleapis.com/css?family=Lora' rel='stylesheet' type='text/css'>

   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@241&family=Raleway:wght@349&display=swap" rel="stylesheet">

   <link rel="stylesheet" href="../assets/css/particles.css">
   <link rel="stylesheet" href="../assets/css/sesion.css">

  </head>
<body>
<div id="particles-js">
<div class="infotext">   
 <header>
         <div class="navbar-brand">
            <a href="../php/inicio_sesion.php"><h1> </h1></a>    
         </div>    
 </header>
 <?php  session_start();

    require ('bd.php'); 

    if(isset($_SESSION['admin'])){
        header('Location: ../inicio_sesion.php');
    }
    
    $error = "";
    if($_SERVER['REQUEST_METHOD']== 'POST'){
        $usuario = filter_var($_POST['txt_user'],FILTER_SANITIZE_STRING);
        $password = $_POST['txt_pswd'];

        if(empty($usuario) || empty($password)){
            $error .=  "<li>Usuario y/o Contraseña Vacíos</li>";            
        }else {
            $consulta = "SELECT * FROM usuarios WHERE id_usuario = '$usuario' AND pswd = '$password'";
            $resultado = $Conexion->query($consulta);
            


            if(!$resultado){
                $error .= "<li>Datos incorrectos</li>" ;
            }
            else if($resultado->num_rows == 1){

               $_SESSION['admin'] = $usuario;
               header('Location: ../inicio.php');   //////////////// AL INICIAR SESION NOS VA A REDIRIGIR A ESTA PAGINA
               
            }if($resultado->num_rows>1 || $resultado->num_rows==0){
                $error .= "<li>Datos Incorrectos</li>";
            }
        }
        
    }

    require('../Login.php');




?>
</div>  
<!-- BG -->
</div>
         <!-- jQuery (Bootstrap JS plugins depend on it) -->
            <script src="../assets/js/jquery-2.1.4.min.js"></script>
            <script src="../assets/js/bootstrap.min.js"></script>
            <script src="../assets/js/script.js"></script>
        <!-- Scripts -->
            <script type="text/javascript" src="../assets/js/particles.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

            <script>
              particlesJS.load('particles-js', '../assets/particles.json', function(){
                 console.log('particles.json loaded...');
                 });
            </script>

    </body>
</html>