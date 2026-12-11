<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

error_reporting(0);
ini_set('display_errors', 0);

$data = json_decode(file_get_contents("php://input"), true);

$id     = intval($data['id'] ?? 0);
$source = $data['source'] ?? '';

if ($id <= 0 || ($source !== 'users' && $source !== 'managers')) {
    echo json_encode(["success"=>false,"message"=>"Invalid ID or source"]);
    exit;
}

$table = ($source === "users") ? "users" : "managers";

$stmt = $conn->prepare("DELETE FROM $table WHERE id=?");
$stmt->bind_param("i", $id);
$ok = $stmt->execute();

if (!$ok) {
    echo json_encode(["success"=>false,"message"=>"DB error"]);
    exit;
}

echo json_encode(["success"=>true,"message"=>"Deleted successfully"]);
