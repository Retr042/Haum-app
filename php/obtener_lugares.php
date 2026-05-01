<?php
include('bd.php');
// Habilitar reporte de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Crear un log de depuración
function debug_log($message) {
    file_put_contents('lugares_debug.log', date('[Y-m-d H:i:s] ') . $message . "\n", FILE_APPEND);
}

//$Conexion = mysqli_connect("localhost", "root", "", "rodrigoreyes");
if (!$Conexion) {
    $error = 'Error de conexión: ' . mysqli_connect_error();
    debug_log($error);
    die(json_encode(['error' => $error]));
}

// Obtener el ID de usuario desde la petición AJAX
$id_usuario = $_GET['id_usuario'] ?? '';

debug_log("ID de usuario recibido: $id_usuario");

if (empty($id_usuario)) {
    debug_log('ID de usuario no proporcionado');
    die(json_encode(['error' => 'ID de usuario no proporcionado']));
}

// consulta para las habitaciones
$sql = "SELECT lugares.id_lugar, lugares.nombre 
        FROM usuario_tarjeta, lugares, tarjeta_lugares 
        WHERE lugares.id_lugar = tarjeta_lugares.id_lugar 
        AND usuario_tarjeta.id_tarjeta = tarjeta_lugares.id_tarjeta
        AND usuario_tarjeta.id_usuario = ?
        ORDER BY nombre ASC";

debug_log("SQL a ejecutar: $sql");
debug_log("Parámetro: $id_usuario");

$stmt = mysqli_prepare($Conexion, $sql);
mysqli_stmt_bind_param($stmt, 's', $id_usuario);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_errno($stmt)) {
    $error = 'Error en la ejecución de la consulta: ' . mysqli_stmt_error($stmt);
    debug_log($error);
    die(json_encode(['error' => $error]));
}

$resultado = mysqli_stmt_get_result($stmt);

$lugares = [];
while ($row = mysqli_fetch_assoc($resultado)) {
    $lugares[] = [
        'id' => $row['id_lugar'],
        'nombre' => $row['nombre']
    ];
}

debug_log("Lugares encontrados: " . count($lugares));
if (count($lugares) === 0) {
    debug_log("Detalles de verificación:");
    
    // Consultas adicionales para debugging
    $verificacion_usuario = "SELECT * FROM usuario_tarjeta WHERE id_usuario = ?";
    $stmt_ver_usuario = mysqli_prepare($Conexion, $verificacion_usuario);
    mysqli_stmt_bind_param($stmt_ver_usuario, 's', $id_usuario);
    mysqli_stmt_execute($stmt_ver_usuario);
    $resultado_ver_usuario = mysqli_stmt_get_result($stmt_ver_usuario);
    $usuario_existe = mysqli_num_rows($resultado_ver_usuario);
    
    $verificacion_tarjeta = "SELECT * FROM tarjeta_lugares WHERE id_tarjeta IN (SELECT id_tarjeta FROM usuario_tarjeta WHERE id_usuario = ?)";
    $stmt_ver_tarjeta = mysqli_prepare($Conexion, $verificacion_tarjeta);
    mysqli_stmt_bind_param($stmt_ver_tarjeta, 's', $id_usuario);
    mysqli_stmt_execute($stmt_ver_tarjeta);
    $resultado_ver_tarjeta = mysqli_stmt_get_result($stmt_ver_tarjeta);
    $lugares_tarjeta = mysqli_num_rows($resultado_ver_tarjeta);
    
    debug_log("Usuario existe: " . ($usuario_existe ? "Sí" : "No"));
    debug_log("Lugares en tarjeta: " . $lugares_tarjeta);
}

echo json_encode($lugares);
mysqli_close($Conexion);
?>