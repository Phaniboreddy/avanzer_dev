<?php
$serverName = "localhost\\SQLEXPRESS"; // Double backslash for PHP string
$connectionOptions = [
    "Database" => "avanzar_dev",
    "Encrypt" => true,
    "TrustServerCertificate" => true
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed",
        "details" => sqlsrv_errors()
    ]);
    exit();
}
?>
