<?php
require_once __DIR__ . "/db.php";

$orderId   = (int)$_POST['id'];
$newStatus = $_POST['status'] ?? '';

$allowed = ['pending','completed','cancelled'];
if (!in_array($newStatus, $allowed)) {
    echo json_encode(['error' => 'Invalid status']);
    exit;
}

/* الحالة القديمة */
$oldQ = $conn->query("SELECT status FROM orders WHERE id=$orderId");
if ($oldQ->num_rows === 0) exit;

$oldStatus = $oldQ->fetch_assoc()['status'];

/* إذا نفس الحالة */
if ($oldStatus === $newStatus) {
    echo json_encode(['success' => true]);
    exit;
}

/* جلب العناصر */
$itemsQ = $conn->query("
    SELECT oi.product_id, oi.quantity, p.stock, p.title
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $orderId
");

/* ===== Pending → Completed ===== */
if ($oldStatus === 'pending' && $newStatus === 'completed') {

    $outOfStockItems = [];

    // 1️⃣ فحص stock
    $outOfStockItems = [];

    while ($item = $itemsQ->fetch_assoc()) {
        if ($item['stock'] < $item['quantity']) {
            $outOfStockItems[] =
                $item['title'] .
                " (requested {$item['quantity']}, available {$item['stock']})";
        }
    }

    if (!empty($outOfStockItems)) {
        echo json_encode([
            'error' => 'insufficient_stock',
            'items' => $outOfStockItems
        ]);
        exit;
    }


    // 2️⃣ الخصم
    $itemsQ->data_seek(0); // نرجع المؤشر للبداية
    while ($item = $itemsQ->fetch_assoc()) {
        $pid = (int)$item['product_id'];
        $qty = (int)$item['quantity'];

        $conn->query("
            UPDATE products
            SET stock = stock - $qty
            WHERE id = $pid
        ");
    }

    // 3️⃣ تحديث الطلب
    $conn->query("
        UPDATE orders
        SET status='completed', confirmed_at=NOW()
        WHERE id=$orderId
    ");

    echo json_encode(['success' => true]);
    exit;
}

/* ===== Completed → Cancelled ===== */
if ($oldStatus === 'completed' && $newStatus === 'cancelled') {

    while ($item = $itemsQ->fetch_assoc()) {
        $pid = (int)$item['product_id'];
        $qty = (int)$item['quantity'];

        $conn->query("
            UPDATE products
            SET stock = stock + $qty
            WHERE id = $pid
        ");
    }

    $conn->query("
        UPDATE orders
        SET status='cancelled'
        WHERE id=$orderId
    ");

    echo json_encode(['success' => true]);
    exit;
}

/* ===== حالات ثانية ===== */
$conn->query("
    UPDATE orders
    SET status='$newStatus'
    WHERE id=$orderId
");

echo json_encode(['success' => true]);
