<?php
  include("bd.php"); //usa el archivo "bd.php"
       $nombre = $_GET['nombre'];
       $estado = $_GET['estado'];

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "UPDATE dispositivos SET Estado = '$estado' WHERE Nombre = '$nombre' "; 

           $resultados = $Conexion->query($Consulta);


        if ($resultados != true )
            {
        
               $datos = ['resp' => false];

            }

        else
            {
           
             $datos = ['resp' => true]; 
            }
       
        }

    echo json_encode($datos);    

?>