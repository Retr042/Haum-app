<?php
include('../bd.php');

$response = ['Success' => false];

// Verificamos que venga el ID por la URL (ej: leer_colores.php?id=1)
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    if ($Conexion) {
        // Solo pedimos los valores que el hardware necesita para ahorrar ancho de banda
        $sql = "SELECT r, g, b, estado FROM rgb_luces WHERE id_rgb = $id LIMIT 1";
        $resultado = mysqli_query($Conexion, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $fila = mysqli_fetch_assoc($resultado);
            
            // Estructura ultra-compacta para el ESP32
            $response = [
                'Success' => true,
                'r' => (int)$fila['r'],
                'g' => (int)$fila['g'],
                'b' => (int)$fila['b'],
                'e' => (int)$fila['estado'] 
            ];
        } else {
            $response['Message'] = 'ID no encontrado';
        }
    }
} else {
    $response['Message'] = 'ID no especificado';
}

header('Content-Type: application/json');
echo json_encode($response);
?>