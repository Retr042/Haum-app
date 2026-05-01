<?php
// 1. Iniciar la sesión para poder guardar los datos del usuario
session_start();

// 2. incluir la conexión a la base de datos
include 'bd.php';

// 3. Establecer la respuesta como JSON
header('Content-Type: application/json');

// 4. preparar la estructura de la respuesta
$response = ["success" => false, "message" => ""];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Obtener y limpiar datos de entrada
    $usuario  = trim($_POST['txt_user'] ?? '');
    $password = $_POST['txt_pswd'] ?? '';

    if (empty($usuario) || empty($password)) {
        $response["message"] = "Usuario y/o contraseña vacíos.";
    } else {
        
        // 5. CONSULTA SEGURA: Usamos sentencias preparadas para evitar Inyección SQL
        $stmt = $Conexion->prepare("SELECT id_usuario, pswd FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        // 6. VERIFICACIÓN
        if ($fila = $resultado->fetch_assoc()) {
            
            // comparamos la contraseña plana con el hash guardado en la BD
            if (password_verify($password, $fila['pswd'])) {
                
                // si es correcto, creamos la sesión
                $_SESSION['admin'] = $fila['id_usuario'];
                
                $response["success"] = true;
                $response["message"] = "Acceso concedido.";
                
            } else {
                // contraseña no coincide con el hash
                $response["message"] = "Usuario o contraseña incorrectos.";
            }
        } else {
            // el usuario no existe en la base de datos
            $response["message"] = "Usuario o contraseña incorrectos.";
        }
        
        $stmt->close();
    }
} else {
    $response["message"] = "Método de solicitud no válido.";
}

// 7. Enviar la respuesta final a JavaScript
echo json_encode($response);