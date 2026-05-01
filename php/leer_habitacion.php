<?php
  include("bd.php"); //usa el archivo "bd.php"
      

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "SELECT * FROM lugares " ; //SELECCIONAR LOS DATOS DE LA BASE Y TABLA "DISPOSITIVOS"

           $resultados = $Conexion->query($Consulta);

             

           $datos = [];  //Se declara el arreglo en el que se almacenaran los RESULTADOS

        foreach($resultados as $res)
             {

                $datos[] =                             //El arreglo son estos datos:
                      [
                     "lugar" => $res["id_lugar"],
                     "nombre" => $res["nombre"],            //Apodos para los datos de la base 
                     "desc" => $res["descripcion"]
                      ];

             }
      
   //print_r($datos);
        }

    echo json_encode($datos);    

?>