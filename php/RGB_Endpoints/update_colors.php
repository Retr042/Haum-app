<?php
include('../bd.php');

// 1. Leemos el JSON enviado (R, G, B, Estado e ID)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$response = ['Success' => false, 'Message' => ''];

// 2. Verificamos que tengamos los datos necesarios
if (isset($data['id_rgb'], $data['r'], $data['g'], $data['b'], $data['estado'])) {
    
    $id = (int)$data['id_rgb'];
    $r  = (int)$data['r'];
    $g  = (int)$data['g'];
    $b  = (int)$data['b'];
    $est = (int)$data['estado'];

    if ($Conexion) {
        // 3. Actualizamos todos los valores de una sola vez
        $sql = "UPDATE rgb_luces 
                SET r = $r, g = $g, b = $b, estado = $est 
                WHERE id_rgb = $id";
        
        $resultado = mysqli_query($Conexion, $sql);

        if ($resultado) {
            $response['Success'] = true;
            $response['Message'] = 'Color actualizado';
        } else {
            $response['Message'] = 'Error al actualizar: ' . mysqli_error($Conexion);
        }
    } else {
        $response['Message'] = 'Error de conexión a la BD';
    }
} else {
    $response['Message'] = 'Json incompleto (body)';
}

header('Content-Type: application/json');
echo json_encode($response);
?>