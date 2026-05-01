<?php
require 'php/bd.php'; // Archivo de conexión a la base de datos

header('Content-Type: application/json');

$sql = "SELECT id_dispositivo, Nombre FROM dispositivos";
$result = $Conexion->query($sql);

if ($result->num_rows > 0) {
    $focos = [];

    while ($row = $result->fetch_assoc()) {
        $focos[] = [
            "id_dispositivo" => $row['id_dispositivo'],
            "nombre" => $row['Nombre']
        ];
    }

    echo json_encode([
        "status" => "success",
        "focos" => $focos
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "No se encontraron focos."
    ]);
}

$Conexion->close();
?>
