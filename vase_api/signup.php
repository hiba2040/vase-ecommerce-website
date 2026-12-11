<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth.php";

$raw = file_get_contents("php://input");
$input = json_decode($raw, true);
if (!is_array($input)) { $input = array(); }

$username = isset($input["username"]) ? trim($input["username"]) : "";
$email    = isset($input["email"]) ? trim($input["email"]) : "";
$password = isset($input["password"]) ? $input["password"] : "";

if ($username === "" || $email === "" || $password === "") {
    http_response_code(400);
    echo json_encode(array("message" => "Missing fields"));
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(array("message" => "Password must be at least 6 chars"));
    exit;
}

if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(array("message" => "PDO not loaded. Check db.php path."));
    exit;
}

/** @var PDO $pdo */
$hash = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
    $stmt->execute(array($username, $email, $hash));

    $_SESSION["user_id"] = (int)$pdo->lastInsertId();
    $_SESSION["username"] = $username;

    echo json_encode(array("message" => "Signed up"));
} catch (Exception $e) {
    if (strpos($e->getMessage(), "Duplicate") !== false) {
        http_response_code(409);
        echo json_encode(array("message" => "Email already used"));
    } else {
        http_response_code(500);
        echo json_encode(array("message" => "Server error"));
    }
}
