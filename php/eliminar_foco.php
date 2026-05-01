<?php
header('Content-Type: application/json');
include 'bd.php';

$response = ['success' => false];

if (!isset($_GET['ID'])) {
    $response['error'] = 'ID no recibido';
    echo json_encode($response);
    exit;
}

$id = intval($_GET['ID']);

$query = "DELETE FROM dispositivos WHERE id_dispositivo = ?";
$stmt = $Conexion->prepare($query);

if (!$stmt) {
    $response['error'] = $Conexion->error;
    echo json_encode($response);
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['error'] = $Conexion->error;
}

echo json_encode($response);

$stmt->close();
$Conexion->close();
