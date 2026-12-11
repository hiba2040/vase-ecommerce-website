<?php
date_default_timezone_set('Asia/Jerusalem');

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/send_email.php";

header('Content-Type: application/json');




$email = $_POST['email'] ?? '';

if ($email === '') {
    echo json_encode([
        "success" => false,
        "message" => "Email missing"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM managers WHERE email = ?");
if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => $conn->error
    ]);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if (!$row = $res->fetch_assoc()) {
    echo json_encode([
        "success" => false,
        "message" => "Email not found"
    ]);
    exit;
}

$manager_id = $row['id'];
$code = rand(100000, 999999);
$expires = date("Y-m-d H:i:s", strtotime("+10 minutes"));

$conn->query("DELETE FROM verification_codes WHERE manager_id = $manager_id");

$stmt = $conn->prepare("
    INSERT INTO verification_codes (manager_id, code, expires_at)
    VALUES (?, ?, ?)
");
$stmt->bind_param("iss", $manager_id, $code, $expires);
$stmt->execute();

if (!sendVerificationEmail($email, $code)) {
    echo json_encode([
        "success" => false,
        "message" => "Email sending failed"
    ]);
    exit;
}

echo json_encode(["success" => true]);
