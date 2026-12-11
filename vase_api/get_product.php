<?php
require_once __DIR__ . "/db.php";
header("Content-Type: application/json; charset=utf-8");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["message" => "PDO not loaded"]);
    exit;
}
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "Invalid id"]);
    exit;
}
$stmt = $pdo->prepare("
  SELECT id, title, price, main_image, gallery, section, is_top_seller, stock
  FROM products
  WHERE id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if ($p) {
    $p["id"] = (int)$p["id"];
    $p["is_top_seller"] = (int)$p["is_top_seller"];
    $p["stock"] = (int)$p["stock"];
    $p["gallery"] = json_decode($p["gallery"], true) ?: [];
}

echo json_encode(["product" => $p], JSON_UNESCAPED_UNICODE);
