<?php
header('Content-Type: application/json');
include 'bd.php';

$response = ["success" => false, "message" => ""];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //1. Recoger y limpiar datos
    $usuario   = trim($_POST['reg_user'] ?? '');
    $nombre    = trim($_POST['reg_name'] ?? '');
    $apellidos = trim($_POST['reg_surname'] ?? '');
    $password  = $_POST['reg_pswd'] ?? '';
    $correo    = trim($_POST['reg_email'] ?? '');
    $telefono  = trim($_POST['reg_tel'] ?? '');

    // 2.Validación básica
    if (empty($usuario) || empty($password) || empty($correo)) {
        $response["message"] = "Por favor, llena los campos obligatorios.";
    } else {
        //3. Verificar si el usuario ya existe
        $checkUser = $Conexion->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ? OR correo = ? OR telefono = ?");
        $checkUser->bind_param("ss", $usuario, $correo, $telefono);
        $checkUser->execute();
        $res = $checkUser->get_result();

        if ($res->num_rows > 0) {
            $response["message"] = "El usuario o el correo ya están registrados.";
        } else {
            // 4.ENCRIPTAR CONTRASEÑA: Muy importante por seguridad
            $passHash = password_hash($password, PASSWORD_BCRYPT);

            //5. Insertar en la base de datos
            $stmt = $Conexion->prepare("INSERT INTO usuarios (id_usuario, nombre, apellidos, pswd, correo, telefono) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $usuario, $nombre, $apellidos, $passHash, $correo, $telefono);

            if ($stmt->execute()) {
                $response["success"] = true;
                $response["message"] = "¡Cuenta creada con éxito!";
            } else {
                $response["message"] = "Error al registrar: " . $Conexion->error;
            }
            $stmt->close();
        }
        $checkUser->close();
    }
}

echo json_encode($response);