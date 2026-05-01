<?php
include('bd.php');
    if($resBD== true)
       {
        $ubicacion = $_GET['puerta'];
        
       $consulta = "SELECT * FROM tarjeta_lugares WHERE id_lugar = '$ubicacion' ORDER BY id_lugar ASC";

        $resultado = $Conexion->query($consulta);

        $datos = [];

            foreach ($resultado as $DATO) 
                  {
                   $datos[] = 
                       [ 

                       'TARJETA' =>$DATO['id_tarjeta'],

                       ];
                  }
            
          #print_r($datos);
          echo json_encode($datos);

        }


?>