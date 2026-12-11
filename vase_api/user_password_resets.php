<?php
require_once __DIR__ . "/db.php";
header("Content-Type: application/json; charset=utf-8");

if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["success"=>false, "message"=>"PDO not loaded"]);
    exit;
}

$body = $_POST ?: [];
$email   = trim($body["email"] ?? "");
$code    = trim($body["code"] ?? "");
$newPass = $body["password"] ?? "";

if ($email === "" || $code === "" || $newPass === "") {
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Missing data"]);
    exit;
}

if (strlen($newPass) < 6) {
    http_response_code(400);
    echo json_encode(["success"=>false,"message"=>"Password too short"]);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["success"=>false,"message"=>"Invalid request"]);
    exit;
}

$user_id = (int)$user["id"];

// ✅ هات آخر كود صالح غير مستخدم
$stmt = $pdo->prepare("
  SELECT id, code_hash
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

$hash = password_hash($newPass, PASSWORD_DEFAULT);

$pdo->beginTransaction();
try {
    // حدّث password في users
    $stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?");
    $stmt->execute([$hash, $user_id]);

    // علم الكود used
    $stmt = $pdo->prepare("UPDATE user_password_resets SET used=1 WHERE id=?");
    $stmt->execute([(int)$row["id"]]);

    $pdo->commit();
    echo json_encode(["success"=>true, "message"=>"Password updated"]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(["success"=>false, "message"=>"Server error"]);
}
