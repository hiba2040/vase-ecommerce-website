<?php
require_once "db.php";
require_once "auth.php";
require_login();

$input = json_decode(file_get_contents("php://input"), true);

$product_id = (int)($input["product_id"] ?? 0);
$rating     = (int)($input["rating"] ?? 0);
$comment    = trim($input["comment"] ?? "");

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid product_id"]);
    exit;
}
if ($rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["message" => "Rating must be 1..5"]);
    exit;
}
if (mb_strlen($comment) < 3) {
    http_response_code(400);
    echo json_encode(["message" => "Comment too short"]);
    exit;
}
if (mb_strlen($comment) > 500) {
    http_response_code(400);
    echo json_encode(["message" => "Comment too long"]);
    exit;
}

$user_id = (int)$_SESSION["user_id"];

/*
  عندك UNIQUE (product_id, user_id)
  فبنستخدم INSERT ... ON DUPLICATE KEY UPDATE
*/
$sql = "
  INSERT INTO reviews (product_id, user_id, rating, comment)
  VALUES (:pid, :uid, :rating, :comment)
  ON DUPLICATE KEY UPDATE
    rating = VALUES(rating),
    comment = VALUES(comment)
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":pid" => $product_id,
    ":uid" => $user_id,
    ":rating" => $rating,
    ":comment" => $comment
]);

echo json_encode(["message" => "Saved"]);
