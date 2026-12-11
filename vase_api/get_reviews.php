<?php
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/auth.php"; // مش ضروري للعرض، بس عادي يكون موجود

header("Content-Type: application/json; charset=utf-8");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["message" => "PDO not loaded"]);
    exit;
}

$product_id = isset($_GET["product_id"]) ? (int)$_GET["product_id"] : 0;
if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid product_id"]);
    exit;
}

// summary
$sumStmt = $pdo->prepare("SELECT COUNT(*) AS count, COALESCE(AVG(rating),0) AS avg
                          FROM reviews WHERE product_id = ?");
$sumStmt->execute([$product_id]);
$summary = $sumStmt->fetch();

// list
$listStmt = $pdo->prepare("
  SELECT r.rating, r.comment, r.created_at, u.username
  FROM reviews r
  JOIN users u ON u.id = r.user_id
  WHERE r.product_id = ?
  ORDER BY r.created_at DESC
");
$listStmt->execute([$product_id]);
$reviews = $listStmt->fetchAll();

echo json_encode([
    "summary" => ["count" => (int)$summary["count"], "avg" => (float)$summary["avg"]],
    "reviews" => $reviews
]);
