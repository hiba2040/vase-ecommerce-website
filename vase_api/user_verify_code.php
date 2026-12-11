<?php
require_once "db.php";
header("Content-Type: application/json; charset=utf-8");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["ok"=>false, "message"=>"PDO not loaded"]);
    exit;
}
$body = $_POST ?: [];
$email = trim($body["email"] ?? "");
$code  = trim($body["code"] ?? "");

if ($email === "" || $code === "") {
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Email and code required"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["success"=>false,"message"=>"Invalid code"]);
    exit;
}

$user_id = (int)$user["id"];

// آخر كود غير مستخدم ولم ينتهي
$stmt = $pdo->prepare("
  SELECT id, code_hash, expires_at, used
  FROM user_password_resets
  WHERE user_id=? AND used=0 AND expires_at > NOW()
  ORDER BY id DESC
  LIMIT 1
");
$stmt->execute([$user_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row || !password_verify($code, $row["code_hash"])) {
    echo json_encode(["success"=>false,"message"=>"Invalid or expired code"]);
    exit;
}

echo json_encode(["success"=>true]);
