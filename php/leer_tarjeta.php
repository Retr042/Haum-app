<?php
include('bd.php');
    if($resBD['bd'] == true)
       {
        
        
       $consulta = "SELECT * FROM tarjeta  ORDER BY nombre_puerta ASC";

        $resultado = $mySQL ->query($consulta);

        $datos = [];

            foreach ($resultado as $DATO) 
                  {
                   $datos[] = 
                       [ 

                       'TARJETA' =>$DATO['id_tarjeta'],
                       'USUARIO' =>$DATO['id_usuario'],
                       'PERMISO' => $DATO ['Permiso'],
                       'UBICACION' => $DATO ['nombre_puerta']

                       ];
                  }
            
          #print_r($datos);
          echo json_encode($datos);

        }


?>