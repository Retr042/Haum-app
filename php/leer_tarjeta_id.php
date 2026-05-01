<?php
include('bd.php');
    if($resBD== true)
       {
        $id = $_GET['id'];
        $nombre_puerta = $_GET['puerta'];

        $consulta = "SELECT * FROM tarjeta_lugares WHERE  id_tarjeta = '$id' and id_lugar = '$nombre_puerta'"; 
  
        $resultado = $Conexion->query($consulta);

        
        $Registros = $resultado->num_rows;
        if ($Registros == 1){
            $Res = true;
        }
        else{
            $Res = false;
        }

        #$datos = ["Resp"=> $Res];
        $datos = ["res"=>"$Res"];  

         
          echo json_encode($datos);

        }


?>