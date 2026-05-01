<?php
include('php/bd.php');
$user = $_POST['user'];
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$password = $_POST['password'];
$email = $_POST['email'];
$phone = $_POST['phone'];

//$cnx = mysqli_connect("localhost", "root","", "rodrigoreyes");
$sql= "INSERT INTO usuarios (id_usuario, nombre, apellidos, pswd, correo, telefono) VALUES('$user', '$name', '$lastname', '$password', '$email', '$phone')";
$rta = mysqli_query($Conexion, $sql);

  if(!$rta){
  	echo "No se inserto";
  }else{ 
  header("Location:puerta.php");
    }
?>