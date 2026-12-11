<?php
session_start();
require_once "db.php";



$orderId = (int)($_POST['id'] ?? 0);
if ($orderId <= 0) exit;

/* ⚠️ إذا كان الطلب completed لازم نرجّع stock */
$orderQ = $conn->query("SELECT status FROM orders WHERE id = $orderId");
if ($orderQ->num_rows === 0) exit;

$status = $orderQ->fetch_assoc()['status'];

if ($status === 'completed') {
    $itemsQ = $conn->query("
        SELECT product_id, quantity
        FROM order_items
        WHERE order_id = $orderId
    ");

    while ($item = $itemsQ->fetch_assoc()) {
        $pid = (int)$item['product_id'];
        $qty = (int)$item['quantity'];

        $conn->query("
            UPDATE products
            SET stock = stock + $qty
            WHERE id = $pid
        ");
    }
}

/* حذف عناصر الطلب */
$conn->query("DELETE FROM order_items WHERE order_id = $orderId");

/* حذف الطلب */
$conn->query("DELETE FROM orders WHERE id = $orderId");
