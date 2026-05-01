<?php
include('php/bd.php');
$id = $_POST['iden'];
$habitacion = $_POST['habit'];
$descripcion = $_POST['desc'];

//$cnx = mysqli_connect("localhost", "root","", "rodrigoreyes");
$sql= "INSERT INTO lugares (id_lugar, nombre, descripcion) VALUES('$id', '$habitacion', '$descripcion')";
$rta = mysqli_query($Conexion, $sql);

  if(!$rta){
  	echo "No se inserto";
  }else{ 
  header("Location:puerta.php");
    }
?>