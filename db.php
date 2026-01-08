<?php
header("Content-Type: application/json");

$host = "localhost";
$user = "root";
$password = "";
$database = "icu_handover";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit;
}
?>
