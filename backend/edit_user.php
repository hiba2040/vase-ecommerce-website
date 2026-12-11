<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

// إخفاء أي warnings حتى ما تكسر JSON (مهم جداً)
error_reporting(0);
ini_set('display_errors', 0);

$data = json_decode(file_get_contents("php://input"), true);

$id       = intval($data['id'] ?? 0);
$username = trim($data['username'] ?? '');
$email    = trim($data['email'] ?? '');
$source   = $data['source'] ?? '';

if ($id <= 0 || $username === '' || $email === '' || ($source !== 'users' && $source !== 'managers')) {
    echo json_encode(["success"=>false,"message"=>"Invalid data"]);
    exit;
}

if ($source === "users") {
    $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $email, $id);
} else {
    // managers table uses `name`
    $stmt = $conn->prepare("UPDATE managers SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $email, $id);
}

$ok = $stmt->execute();

if (!$ok) {
    echo json_encode(["success"=>false,"message"=>"DB error"]);
    exit;
}

echo json_encode(["success"=>true,"message"=>"Edited successfully"]);
