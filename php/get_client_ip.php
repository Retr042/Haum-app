<?php
header('Content-Type: application/json');

// Incluye tu conexión si la necesitas; aquí no es obligatorio
// include('bd.php');

// Determinar IP real vista por el servidor, con manejo de proxies
$ip = null;

// Priorizar cabeceras comunes usadas por proxies / balanceadores
$possible_headers = [
    'HTTP_X_FORWARDED_FOR',
    'HTTP_CLIENT_IP',
    'HTTP_X_REAL_IP',
    'HTTP_X_CLUSTER_CLIENT_IP',
    'HTTP_CF_CONNECTING_IP'
];

foreach ($possible_headers as $h) {
    if (!empty($_SERVER[$h])) {
        // X-Forwarded-For puede contener lista de IPs: tomar la primera
        $parts = explode(',', $_SERVER[$h]);
        $ipCandidate = trim($parts[0]);
        if (filter_var($ipCandidate, FILTER_VALIDATE_IP)) {
            $ip = $ipCandidate;
            break;
        }
    }
}

// Si no vino por cabeceras, usar REMOTE_ADDR
if ($ip === null && !empty($_SERVER['REMOTE_ADDR'])) {
    $ip = $_SERVER['REMOTE_ADDR'];
}

// Responder con información adicional para depuración
$response = [
    'success' => true,
    'client_ip' => $ip ?? '',
    // opcional: mostrar todas las cabeceras útiles
    'headers' => [
        'REMOTE_ADDR' => $_SERVER['REMOTE_ADDR'] ?? '',
        'HTTP_X_FORWARDED_FOR' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? '',
        'HTTP_CLIENT_IP' => $_SERVER['HTTP_CLIENT_IP'] ?? '',
        'HTTP_X_REAL_IP' => $_SERVER['HTTP_X_REAL_IP'] ?? ''
    ]
];

echo json_encode($response, JSON_PRETTY_PRINT);
exit;
