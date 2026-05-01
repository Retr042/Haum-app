<?php
include('php/bd.php');
$id = $_GET['id_tarjeta'];

//$cnx = mysqli_connect("localhost", "root", "", "rodrigoreyes");
$sql = "DELETE FROM usuario_tarjeta WHERE id_tarjeta = '$id'";
$rta = mysqli_query($Conexion, $sql);

  if(!$rta){
  	echo "No se borró";
  }else{ 
  header("Location:puerta.php");
    }
?>