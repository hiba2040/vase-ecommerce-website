<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/mail.php";
header("Content-Type: application/json; charset=utf-8");

if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["success"=>false, "message"=>"PDO not loaded"]);
    exit;
}

$body = $_POST ?: [];
$email = trim($body["email"] ?? "");

if ($email === "") {
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Email is required"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    // ما نفضح إذا الإيميل موجود أو لا
    echo json_encode(["success"=>true,"message"=>"If email exists, code was sent"]);
    exit;
}

$user_id = (int)$user["id"];

$code = (string)random_int(100000, 999999);
$code_hash = password_hash($code, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
  INSERT INTO user_password_resets(user_id, code_hash, used, expires_at, created_at)
  VALUES(?, ?, 0, DATE_ADD(NOW(), INTERVAL 10 MINUTE), NOW())
");
$stmt->execute([$user_id, $code_hash]);

$sent = sendResetCodeEmail($email, $code);

if (!$sent) {
    http_response_code(500);
    echo json_encode(["success"=>false,"message"=>"Email sending failed"]);
    exit;
}


echo json_encode(["success"=>true, "message"=>"Code sent"]);
exit;
