<?php
require_once "db.php";
session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($pdo)) { http_response_code(500); echo json_encode(["ok"=>false,"message"=>"PDO not loaded"]); exit; }

// (اختياري) هون تحطي شرط "هل المستخدم مدير؟" إذا عندك role
$body = json_decode(file_get_contents("php://input"), true);
$orderId = (int)($body["order_id"] ?? 0);
if ($orderId <= 0) { http_response_code(400); echo json_encode(["ok"=>false,"message"=>"Invalid order_id"]); exit; }

try {
    $pdo->beginTransaction();

    // اقفل الطلب
    $o = $pdo->prepare("SELECT id, status FROM orders WHERE id=? FOR UPDATE");
    $o->execute([$orderId]);
    $order = $o->fetch(PDO::FETCH_ASSOC);

    if (!$order) { $pdo->rollBack(); http_response_code(404); echo json_encode(["ok"=>false,"message"=>"Order not found"]); exit; }
    if ($order["status"] !== "pending") { $pdo->rollBack(); echo json_encode(["ok"=>false,"message"=>"Order already processed"]); exit; }

    // جيب items
    $it = $pdo->prepare("SELECT product_id, quantity FROM order_items WHERE order_id=?");
    $it->execute([$orderId]);
    $items = $it->fetchAll(PDO::FETCH_ASSOC);

    // تحقق من الستوك + نقص
    $getStock = $pdo->prepare("SELECT stock FROM products WHERE id=? FOR UPDATE");
    $decStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id=?");

    foreach ($items as $row) {
        $pid = (int)$row["product_id"];
        $qty = (int)$row["quantity"];

        $getStock->execute([$pid]);
        $p = $getStock->fetch(PDO::FETCH_ASSOC);
        if (!$p) { $pdo->rollBack(); echo json_encode(["ok"=>false,"message"=>"Product missing: $pid"]); exit; }

        $stock = (int)$p["stock"];
        if ($stock < $qty) {
            $pdo->rollBack();
            echo json_encode(["ok"=>false,"message"=>"Not enough stock for product $pid (have $stock, need $qty)"]);
            exit;
        }

        $decStock->execute([$qty, $pid]);
    }

    // حدّث الطلب confirmed
    $up = $pdo->prepare("UPDATE orders SET status='confirmed', confirmed_at=NOW() WHERE id=?");
    $up->execute([$orderId]);

    $pdo->commit();
    echo json_encode(["ok"=>true]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(["ok"=>false,"message"=>"Server error"]);
}
