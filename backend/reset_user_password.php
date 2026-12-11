<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

error_reporting(0);
ini_set('display_errors', 0);

$data = json_decode(file_get_contents("php://input"), true);

$id       = intval($data['id'] ?? 0);
$password = $data['password'] ?? '';
$source   = $data['source'] ?? '';

if ($id <= 0 || $password === '' || ($source !== 'users' && $source !== 'managers')) {
    echo json_encode(["success"=>false,"message"=>"Invalid data"]);
    exit;
}

$table = ($source === "users") ? "users" : "managers";

// تشفير
$hash = password_hash($password, PASSWORD_DEFAULT);

// عدّلي اسم العمود إذا مش password
$stmt = $conn->prepare("UPDATE $table SET password=? WHERE id=?");
$stmt->bind_param("si", $hash, $id);

$ok = $stmt->execute();

if (!$ok) {
    echo json_encode(["success"=>false,"message"=>"DB error"]);
    exit;
}

echo json_encode(["success"=>true,"message"=>"Password reset successfully"]);
