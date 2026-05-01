<?php
include('../bd.php');

// 1. Leemos el "Body" de la petición (equivalente a req.body en Node)
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// 2. preview de la respuesta
$response = ['Success' => false, 'Message' => ''];

// 3. comprobamos que el JSON no venga vacio y se haya insertado un nombre
if (isset($data['nombre']) && !empty($data['nombre'])) {
    $nombre = mysqli_real_escape_string($Conexion, $data['nombre']);

    $Consulta = "INSERT INTO rgb_luces (nombre_lugar, r, g, b, estado) VALUES ('$nombre', 0, 0, 0, 0)";
    $resultado = mysqli_query($Conexion, $Consulta);

    if ($resultado) {
        $response['Success'] = true;
        $response['Message'] = 'Tira LED registrada correctamente';
    } else {
        $response['Message'] = 'Error al insertar: ' . mysqli_error($Conexion);
    }
} else {
    $response['Message'] = 'No se recibió el nombre de la tira';
}

header('Content-Type: application/json');
echo json_encode($response);
?>