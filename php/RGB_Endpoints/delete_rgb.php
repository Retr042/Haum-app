<?php
include('../bd.php');
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $response = ['Success' => false, 'Message' => ''];

    if(isset($data['id_rgb'])){
        $id = (int)$data['id_rgb'];

        if($Conexion){
            $sql = "DELETE FROM rgb_luces WHERE id_rgb = $id";
            $resultado = mysqli_query($Conexion, $sql);

            if($resultado){
                $response['Success'] = true;
                $response['Message'] = 'RGB eliminado';
            }else{
                $response['Message'] = 'Error SQL: ' . mysqli_error($Conexion);
            }
        }else{
            $response['Message'] = 'No se pudo conectar a BD';
        }
    }else{
        $response['Message'] = 'Datos faltantes';
    }
 header('Content-Type: application/json');
 echo json_encode($response);   
?>