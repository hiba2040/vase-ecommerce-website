<?php
require_once __DIR__ . "/db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["message" => "PDO not loaded"]);
    exit;
}
$input = json_decode(file_get_contents("php://input"), true);
if (!is_array($input)) { $input = []; }

$username = isset($input["username"]) ? trim($input["username"]) : "";
$password = isset($input["password"]) ? $input["password"] : "";

if ($username === "" || $password === "") {
    http_response_code(400);
    echo json_encode(["message" => "Missing fields"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user["password_hash"])) {
    http_response_code(401);
    echo json_encode(["message" => "Invalid username or password"]);
    exit;
}

$_SESSION["user_id"] = (int)$user["id"];
$_SESSION["username"] = $user["username"];

echo json_encode(["message" => "Logged in"]);
