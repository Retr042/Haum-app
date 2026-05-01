<?php
  include("bd.php"); //usa el archivo "bd.php"
       $id = $_GET['ID'];

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "SELECT * FROM dispositivos WHERE id_dispositivo = '$id' "; //SELECCIONAR LOS DATOS DE LA BASE Y TABLA "DISPOSITIVOS"

           $resultados = $Conexion->query($Consulta);

               //print_r($resultados);

           $datos = [];  //Se declara el arreglo en el que se almacenaran los RESULTADOS

        foreach($resultados as $res)
             {

                $datos[] =                             //El arreglo son estos datos:
                      [
                     "ID" => $res["id_dispositivo"],
                     "NAME" => $res["Nombre"],            //Apodos para los datos de la base 
                     "STATE" => $res["Estado"]
                      ];

             }
      
   //print_r($datos);
        }

    echo json_encode($datos);    

?>