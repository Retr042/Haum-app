<?php
include('bd.php');

if (!$Conexion) {
    die(json_encode(['success' => false, 'error' => mysqli_connect_error()]));
}

$data = json_decode(file_get_contents('php://input'), true);

$usuario = $data['usuario'];
$habitacion = $data['habitacion'];
$tarjeta = $data['tarjeta'];

$response = ['success' => false, 'msg' => ''];

// 1. Verificar si la tarjeta ya existe en usuario_tarjeta
$sql_check = "SELECT id_tarjeta FROM usuario_tarjeta WHERE id_tarjeta = ?";
$stmt = $Conexion->prepare($sql_check);
$stmt->bind_param("s", $tarjeta);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // ✅ Ya existe en usuario_tarjeta → solo insertamos en tarjeta_lugares
    $sql1 = "INSERT INTO tarjeta_lugares (id_lugar, id_tarjeta) VALUES (?, ?)";
    $stmt1 = $Conexion->prepare($sql1);
    $stmt1->bind_param("ss", $habitacion, $tarjeta);
    if ($stmt1->execute()) {
        $response = ['success' => true, 'msg' => 'Acceso agregado (tarjeta ya estaba registrada)'];
    } else {
        $response = ['success' => false, 'msg' => 'Error al agregar acceso: ' . $stmt1->error];
    }
    $stmt1->close();
} else {
    // ❌ No existe en usuario_tarjeta → registramos en ambas
    $Conexion->begin_transaction();
    try {
        // Insertar en usuario_tarjeta
        $sql2 = "INSERT INTO usuario_tarjeta (id_tarjeta, id_usuario) VALUES (?, ?)";
        $stmt2 = $Conexion->prepare($sql2);
        $stmt2->bind_param("ss", $tarjeta, $usuario);
        $stmt2->execute();

        // Insertar en tarjeta_lugares
        $sql1 = "INSERT INTO tarjeta_lugares (id_lugar, id_tarjeta) VALUES (?, ?)";
        $stmt1 = $Conexion->prepare($sql1);
        $stmt1->bind_param("ss", $habitacion, $tarjeta);
        $stmt1->execute();

        $Conexion->commit();
        $response = ['success' => true, 'msg' => 'Tarjeta y acceso registrados correctamente'];
    } catch (Exception $e) {
        $Conexion->rollback();
        $response = ['success' => false, 'msg' => 'Error en el registro: ' . $e->getMessage()];
    }
}

// Cerrar conexiones
$stmt->close();
mysqli_close($Conexion);

// Respuesta final en JSON
echo json_encode($response);
?>
