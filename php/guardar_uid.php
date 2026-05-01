<?php

$data = json_decode(file_get_contents('php://input'), true);
$uid = $data['uid'];

// Guardar temporalmente el UID en una sesión o archivo
file_put_contents('ultimo_uid.txt', $uid);  

//resp
echo json_encode(['success' => true, 'message' => 'UID guardado']);
?>
