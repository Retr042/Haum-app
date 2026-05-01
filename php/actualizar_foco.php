<?php
  include("bd.php"); //usa el archivo "bd.php"
       $id = $_GET['ID'];
       $estado = $_GET['STATE'];

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "UPDATE dispositivos SET Estado = '$estado' WHERE id_dispositivo = '$id' "; 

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