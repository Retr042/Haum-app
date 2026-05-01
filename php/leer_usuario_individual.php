<?php
include ("bd.php");

// Verificamos que se reciba el parámetro
if(isset($_GET['usuario'])) {
    $usuario = $_GET['usuario'];

    // CORRECCIÓN: Agregamos comillas simples '$usuario' en la consulta
    $Consulta = "SELECT nombre, apellidos, correo, telefono FROM usuarios WHERE id_usuario = '$usuario'";
    $response = $Conexion->query($Consulta);

    $datos = [];

    if ($response && $response->num_rows > 0) {
        // Usamos fetch_assoc para obtener una sola fila (ya que el ID es único)
        $res = $response->fetch_assoc();
        $datos = [
            "Nombre" => $res["nombre"],
            "Apellidos" => $res["apellidos"],
            "Correo" => $res["correo"],
            "Telefono" => $res["telefono"]
        ];
    } else {
        $datos = ['Error' => 'Usuario no encontrado'];
    }
    
    // Cabecera para que el navegador sepa que es JSON
    header('Content-Type: application/json');
    echo json_encode($datos);
}
?>