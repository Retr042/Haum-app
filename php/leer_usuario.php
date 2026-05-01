<?php
  include("bd.php"); //usa el archivo "bd.php"
      

        if($resBD  == true)  //Si conecta con la base de datos
        {

           $Consulta = "SELECT * FROM usuarios " ; //SELECCIONAR LOS DATOS DE LA BASE Y TABLA "DISPOSITIVOS"

           $resultados = $Conexion->query($Consulta);

             

           $datos = [];  //Se declara el arreglo en el que se almacenaran los RESULTADOS

        foreach($resultados as $res)
             {

                $datos[] =                             //El arreglo son estos datos:
                      [
                     "user" => $res["id_usuario"],
                     "name" => $res["nombre"],            //Apodos para los datos de la base 
                     "lastname" => $res["apellidos"],
                     "pswd" => $res["pswd"],
                     "email" => $res["correo"],
                     "phone" => $res["telefono"]
                      ];

             }
      
   //print_r($datos);
        }

    echo json_encode($datos);    

?>