<?php
  include("bd.php"); //usa el archivo "bd.php"

      //$propietario = $_GET['id_usuario'];
      //$tarjeta = $_GET['id_tarjeta'];

        if($resBD  == true)  //Si conecta con la base de datos
        {

           //$Consulta = "SELECT lugares.nombre 
           //FROM usuario_tarjeta, lugares, tarjeta_lugares 
           //WHERE lugares.id_lugar = tarjeta_lugares.id_lugar 
           //AND usuario_tarjeta.id_tarjeta = tarjeta_lugares.id_tarjeta
           //AND usuario_tarjeta.id_usuario = "Roy" 
            //ORDER BY nombre asc" ; //SELECCIONAR LOS DATOS DE LA BASE Y TABLA
           $Consulta =  "SELECT * FROM lugares";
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
        }

    echo json_encode($datos);    

?>