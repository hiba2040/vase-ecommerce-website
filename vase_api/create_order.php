<?php
require_once "db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($pdo)) {
    http_response_code(500);
    echo json_encode(["ok"=>false, "message"=>"PDO not loaded"]);
    exit;
}

$body = json_decode(file_get_contents("php://input"), true);
if (!$body) { http_response_code(400); echo json_encode(["ok"=>false,"message"=>"Bad JSON"]); exit; }

$first_name = trim($body["first_name"] ?? "");
$last_name  = trim($body["last_name"] ?? "");
$country    = trim($body["country"] ?? "");
$city       = trim($body["city"] ?? "");
$address    = trim($body["address"] ?? "");
$phone      = trim($body["phone"] ?? "");
$payment    = trim($body["payment_method"] ?? "cash");
$items      = $body["items"] ?? [];

if ($first_name==="" || $last_name==="" || $country==="" || $city==="" || $address==="" || $phone==="") {
    http_response_code(400);
    echo json_encode(["ok"=>false, "message"=>"Missing fields"]);
    exit;
}
if (!is_array($items) || count($items) === 0) {
    http_response_code(400);
    echo json_encode(["ok"=>false, "message"=>"Cart is empty"]);
    exit;
}

// optional: لو بدك تربطيه باليوزر (لو logged in)
$user_id = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : null;

try {
    $pdo->beginTransaction();

    // نحسب total من DB (مش من الواجهة) عشان الأمان
    $total = 0.0;

    $stmtProduct = $pdo->prepare("SELECT id, price FROM products WHERE id=?");
    $orderItems = [];

    foreach ($items as $it) {
        $pid = (int)($it["product_id"] ?? 0);
        $qty = (int)($it["quantity"] ?? 0);
        if ($pid <= 0 || $qty <= 0) continue;

        $stmtProduct->execute([$pid]);
        $p = $stmtProduct->fetch(PDO::FETCH_ASSOC);
        if (!$p) continue;

        $price = (float)$p["price"];
        $line  = $price * $qty;
        $total += $line;

        $orderItems[] = ["product_id"=>$pid, "quantity"=>$qty, "price"=>$price];
    }

    if (count($orderItems) === 0) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(["ok"=>false, "message"=>"No valid items"]);
        exit;
    }

    // لازم يكون عندك عمود status في orders (بنضيفه بالخطوة 2)
    $stmtOrder = $pdo->prepare("
    INSERT INTO orders (user_id, first_name, last_name, country, city, address, phone, payment_method, total, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
  ");
    $stmtOrder->execute([$user_id, $first_name, $last_name, $country, $city, $address, $phone, $payment, $total]);
    $order_id = (int)$pdo->lastInsertId();

    $stmtItem = $pdo->prepare("
    INSERT INTO order_items (order_id, product_id, quantity, price)
    VALUES (?, ?, ?, ?)
  ");

    foreach ($orderItems as $oi) {
        $stmtItem->execute([$order_id, $oi["product_id"], $oi["quantity"], $oi["price"]]);
    }

    $pdo->commit();
    echo json_encode(["ok"=>true, "order_id"=>$order_id]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(["ok"=>false, "message"=>"Server error"]);
}
