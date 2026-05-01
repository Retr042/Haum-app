<?php
  $usuario = "idea";
  $pswd = "idea123";
  $url = "base";
  $bd = "rodrigoreyes";
  $puerto = 3306;

  $Conexion = new mysqli($url, $usuario, $pswd, $bd, $puerto);

  if ($Conexion->connect_error) {
      //die("Error de conexión: " . $Conexion->connect_error);
      $resBD = false;
  }else{
    $resBD = true;
  }

  $Conexion->set_charset("utf8"); 