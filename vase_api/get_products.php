<?php
require_once __DIR__ . "/db.php";
header("Content-Type: application/json; charset=utf-8");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["message" => "PDO not loaded"]);
    exit;
}$stmt = $pdo->query("
  SELECT id, title, price, main_image, gallery, section, is_top_seller, stock
  FROM products
  ORDER BY id DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as &$r) {
    $r["id"] = (int)$r["id"];
    $r["is_top_seller"] = (int)$r["is_top_seller"];
    $r["stock"] = (int)$r["stock"];              // ✅ مهم
    $r["gallery"] = json_decode($r["gallery"], true) ?: [];
}

echo json_encode(["products" => $rows], JSON_UNESCAPED_UNICODE);
