<?php
  include("bd.php"); //usa el archivo "bd.php"
       $id = $_GET['ID'];
       $R = (int)$_GET['R'];
       $G = (int)$_GET['G'];
       $B = (int)$_GET['B'];

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "UPDATE rgb SET rojo = '$R', verde =$G, azul =$B WHERE id_rgb = $id"; 

           $resultados = $Conexion->query($Consulta);

               //print_r($resultados);

           



        if ($resultados != true )
            {
        
               $datos = ['resp' => false];

            }

        else
            {
           
             $datos = ['resp' => true]; 
            }
        /*foreach($resultados as $res)
             {

                $datos[] =                             //El arreglo son estos datos:
                      [
                     "ID" => $res["id_dispositivo"],
                     "NAME" => $res["Nombre"],            //Apodos para los datos de la base 
                     "STATE" => $res["Estado"]
                      ];

             }*/
      
   
        }

    echo json_encode($datos);    

?>