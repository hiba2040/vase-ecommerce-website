<?php
header("Content-Type: application/json; charset=utf-8");

$host = "localhost";
$db   = "vase_db";
$user = "root";
$pass = ""; // عدّليها إذا عندك باسورد
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = array(
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
);

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => "DB connection failed"));
    exit;
}
