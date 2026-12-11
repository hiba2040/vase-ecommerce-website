<?php
require_once __DIR__ . "/db.php";

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = trim($_POST['password'] ?? '');

if ($name === '' || $email === '' || $pass === '') {
    echo "empty";
    exit;
}

/* هل الإيميل موجود؟ */
$check = $conn->prepare("SELECT id FROM managers WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    echo "exists";
    exit;
}

/* تشفير كلمة المرور */
$hashed = password_hash($pass, PASSWORD_DEFAULT);

/* إدخال المستخدم */
$stmt = $conn->prepare(
    "INSERT INTO managers (name, email, password) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $name, $email, $hashed);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}
