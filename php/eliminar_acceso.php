<?php
include('bd.php');
header('Content-Type: application/json');

// Obtener datos del POST
$id_usuario = $_POST['id_usuario'] ?? '';
$id_lugar = $_POST['id_lugar'] ?? '';

if (empty($id_usuario) || empty($id_lugar)) {
    echo json_encode(['success' => false, 'error' => 'Datos incompletos']);
    exit;
}

// Buscar la tarjeta del usuario
$sql_tarjeta = "SELECT id_tarjeta FROM usuario_tarjeta WHERE id_usuario = ?";
$stmt = mysqli_prepare($Conexion, $sql_tarjeta);
mysqli_stmt_bind_param($stmt, 's', $id_usuario);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$tarjeta = mysqli_fetch_assoc($resultado);

if (!$tarjeta) {
    echo json_encode(['success' => false, 'error' => 'No se encontró la tarjeta del usuario']);
    exit;
}

// Eliminar el acceso específico
$sql_eliminar = "DELETE FROM tarjeta_lugares WHERE id_tarjeta = ? AND id_lugar = ?";
$stmt = mysqli_prepare($Conexion, $sql_eliminar);
mysqli_stmt_bind_param($stmt, 'ss', $tarjeta['id_tarjeta'], $id_lugar);
mysqli_stmt_execute($stmt);

// Responder según el resultado
if (mysqli_affected_rows($Conexion) > 0) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'No se encontró el acceso para eliminar']);
}

mysqli_close($Conexion);
exit;
?>
