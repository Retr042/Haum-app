<?php
  include("bd.php"); //usa el archivo "bd.php"
       $nombre = $_GET['nombre'];
        if($resBD  == true)  //Si conecta con la base de datos
        {
           $Consulta = "SELECT * FROM dispositivos WHERE Nombre = '$nombre'  "; 
           $resultados = $Conexion->query($Consulta);

           $datos = [];

           foreach($resultados as $res){
             $datos = [
                'ID' => $res['id_dispositivo'],
                'Nombre' => $res['Nombre'],
                'Estado' => $res['Estado']
             ];
           }
        }

    echo json_encode($datos);    

?>