<?php
include('php/bd.php');

$propietario = $_POST['propietario'];
$tarjeta_ant = $_POST['tarjeta']; // La que ya tenía
$newtarjeta  = $_POST['newtarjeta']; // La que viene del lector
$nombre      = $_POST['nombre'];
$apellidos   = $_POST['apellidos'];
$correo      = $_POST['correo'];
$telefono    = $_POST['telefono'];

// 1. Lógica para la Tarjeta: Si el lector no detectó nada, usamos la anterior
$tarjeta_a_guardar = (!empty($newtarjeta)) ? $newtarjeta : $tarjeta_ant;

// 2. Actualización de datos personales 
$sql = "UPDATE usuarios SET 
        nombre = '$nombre', 
        apellidos = '$apellidos', 
        correo = '$correo', 
        telefono = '$telefono' 
        WHERE id_usuario = '$propietario'";

$rta = mysqli_query($Conexion, $sql);

// 3. Actualización de la tarjeta
$sql2 = "UPDATE usuario_tarjeta SET 
         id_tarjeta = '$tarjeta_a_guardar' 
         WHERE id_usuario = '$propietario'";

$rta2 = mysqli_query($Conexion, $sql2);

if (!$rta || !$rta2) {
    echo "Error: " . mysqli_error($Conexion);
} else { 
    header("Location: puerta.php?res=success");
    exit(); 
}
?>