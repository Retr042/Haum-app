<?php
include('../bd.php');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$response = ['Success' => false, 'Message' => ''];

if (isset($data['id_rgb'], $data['nuevo_nombre'])) {
    
    $id = (int)$data['id_rgb'];
    $nuevoNombre = mysqli_real_escape_string($Conexion, $data['nuevo_nombre']);

    if ($Conexion) {
        $sql = "UPDATE rgb_luces SET nombre_lugar = '$nuevoNombre' WHERE id_rgb = $id";
        $resultado = mysqli_query($Conexion, $sql);

        if ($resultado) {
            $response['Success'] = true;
            $response['Message'] = 'Nombre actualizado correctamente';
        } else {
            $response['Message'] = 'Error SQL: ' . mysqli_error($Conexion);
        }
    }
} else {
    $response['Message'] = 'Datos insuficientes';
}

header('Content-Type: application/json');
echo json_encode($response);
?>