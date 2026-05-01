<?php
include('../bd.php');

$response = ['Success' => false, 'Data' => []];

if ($Conexion) {
    
    $sql = "SELECT id_rgb, nombre_lugar, r, g, b, estado FROM rgb_luces ORDER BY nombre_lugar ASC";
    $resultado = mysqli_query($Conexion, $sql);

    if ($resultado) {
        $tiras = [];
        while ($fila = mysqli_fetch_assoc($resultado)) {
            // convertimos los valores a enteros para que el JS no los trate como texto
            $fila['id_rgb'] = (int)$fila['id_rgb'];
            $fila['r'] = (int)$fila['r'];
            $fila['g'] = (int)$fila['g'];
            $fila['b'] = (int)$fila['b'];
            $fila['estado'] = (int)$fila['estado'];
            
            $tiras[] = $fila;
        }
        $response['Success'] = true;
        $response['Data'] = $tiras;
    } else {
        $response['Message'] = "Error SQL: " . mysqli_error($Conexion);
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>