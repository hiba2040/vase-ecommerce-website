<?php
date_default_timezone_set('Asia/Jerusalem');

require_once __DIR__ . "/db.php";

header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$code  = trim($_POST['code'] ?? '');

$stmt = $conn->prepare("
    SELECT vc.id
    FROM verification_codes vc
    JOIN managers m ON vc.manager_id = m.id
    WHERE m.email = ? AND vc.code = ? AND vc.expires_at > NOW()
");
$stmt->bind_param("ss", $email, $code);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid or expired code"
    ]);
}
