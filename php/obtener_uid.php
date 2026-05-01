<?php

$archivo = 'ultimo_uid.txt';
$tiempo_limite = 5;  

if (file_exists($archivo)) {
   
    $tiempo_modificacion = filemtime($archivo);

    // si han pasado los 5s
    if (time() - $tiempo_modificacion > $tiempo_limite) {
        file_put_contents($archivo, '');  // Vacía el archivo
        echo json_encode(['uid' => null]);  
    } else {
        // si el tiempo no ha pasado, envía el UID
        $uid = file_get_contents($archivo);
        echo json_encode(['uid' => $uid]);
    }
} else {
    // si no existe ultimo_uid
    echo json_encode(['uid' => null]);
}
?>

