<?php
include('php/bd.php');
//$id = $_POST['id'];
$foco = $_POST['foco'];
//$estado = $_POST['state'];

//$cnx = mysqli_connect("localhost", "root","", "rodrigoreyes");
$sql= "INSERT INTO dispositivos (Nombre, Estado) VALUES('$foco', 0)";
$rta = mysqli_query($Conexion, $sql);

  if(!$rta){
  	echo "No se inserto";
  }else{ 
  header("Location:focos.php");
    }
?>