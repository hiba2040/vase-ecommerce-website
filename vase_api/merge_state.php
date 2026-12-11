<?php
require_once "db.php";
session_start();
header("Content-Type: application/json");
if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["message" => "PDO not loaded"]);
    exit;
}
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["ok"=>false, "message"=>"Not logged in"]);
    exit;
}

$body = json_decode(file_get_contents("php://input"), true);
$client = $body["state"] ?? [];

$user_id = (int)$_SESSION["user_id"];
$stmt = $pdo->prepare("SELECT state_json FROM user_state WHERE user_id=?");
$stmt->execute([$user_id]);
$row = $stmt->fetch();
$server = $row ? (json_decode($row["state_json"], true) ?: []) : [];

/* merge rules:
 - favorites: union
 - cart: merge qty by product_id
 - other keys: client overrides if موجود
*/
$merged = $server;

// favorites union
$sf = $server["favorites_ids"] ?? [];
$cf = $client["favorites_ids"] ?? [];
$merged["favorites_ids"] = array_values(array_unique(array_map("intval", array_merge($sf, $cf))));

// cart merge
$sc = $server["cart_items"] ?? [];
$cc = $client["cart_items"] ?? [];
$map = [];
foreach ($sc as $it) {
    $pid = (int)($it["product_id"] ?? 0);
    $qty = (int)($it["qty"] ?? 0);
    if ($pid) $map[$pid] = ($map[$pid] ?? 0) + max(0,$qty);
}
foreach ($cc as $it) {
    $pid = (int)($it["product_id"] ?? 0);
    $qty = (int)($it["qty"] ?? 0);
    if ($pid) $map[$pid] = ($map[$pid] ?? 0) + max(0,$qty);
}
$out = [];
foreach ($map as $pid=>$qty) $out[] = ["product_id"=>$pid, "qty"=>$qty];
$merged["cart_items"] = $out;

// any other keys (theme/language/filters...) client overrides if exists
foreach ($client as $k=>$v) {
    if ($k === "favorites_ids" || $k === "cart_items") continue;
    $merged[$k] = $v;
}

$state_json = json_encode($merged, JSON_UNESCAPED_UNICODE);
$stmt = $pdo->prepare("
  INSERT INTO user_state(user_id, state_json)
  VALUES(?, ?)
  ON DUPLICATE KEY UPDATE state_json=VALUES(state_json)
");
$stmt->execute([$user_id, $state_json]);

echo json_encode(["ok"=>true, "state"=>$merged]);
