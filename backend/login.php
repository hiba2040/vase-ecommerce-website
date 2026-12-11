<?php
session_start();
require "db.php";

header('Content-Type: application/json');

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    echo json_encode(["success" => false, "message" => "invalid"]);
    exit;
}

$sql = "SELECT * FROM managers WHERE name = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["success" => false, "message" => "invalid"]);
    exit;
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    echo json_encode(["success" => false, "message" => "invalid"]);
    exit;
}

if ($user['is_approved'] == 0) {
    echo json_encode(["success" => false, "message" => "not_approved"]);
    exit;
}

$_SESSION['manager_id']   = $user['id'];
$_SESSION['manager_name'] = $user['name'];
$_SESSION['manager_role'] = $user['role']; // ✅


echo json_encode(["success" => true]);
