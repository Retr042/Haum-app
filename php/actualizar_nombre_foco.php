<?php
include 'bd.php';

$id = $_GET['ID'];
$nombre = $_GET['NAME'];

$query = "UPDATE dispositivos SET Nombre = ? WHERE id_dispositivo = ?";
$stmt = $Conexion->prepare($query);
$stmt->bind_param("si", $nombre, $id);

$response = array();
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
    $response['error'] = $Conexion->error;
}

echo json_encode($response);
$stmt->close();
$Conexion->close();
exit;
?>