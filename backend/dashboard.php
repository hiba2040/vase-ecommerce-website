<?php
session_start();
error_reporting(0);
ini_set('display_errors', 0);

/* حماية الصفحة */
if (!isset($_SESSION['manager_id'])) {
    header("Location: manager_login.php");
    exit;
}

require_once "../backend/db.php";

/* ===== Statistics ===== */

// عدد المستخدمين
$usersCount = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];

// عدد المنتجات
$productsCount = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
)->fetch_assoc()['total'];

// عدد الطلبات
$ordersCount = $conn->query(
    "SELECT COUNT(*) AS total FROM orders"
)->fetch_assoc()['total'];

// مجموع الأرباح (اختياري)
$revenueRow = $conn->query(
    "SELECT SUM(total) AS revenue FROM orders"
)->fetch_assoc();
$totalRevenue = $revenueRow['revenue'] ?? 0;

// آخر 5 طلبات
$recentOrders = $conn->query(
    "SELECT id, first_name, last_name, total, created_at
     FROM orders
     ORDER BY created_at DESC
     LIMIT 5"
);
/* ===== Charts Data ===== */

/* ======================
   WEEKLY (current week)
====================== */
$weekly = array_fill(0, 7, 0);

$q = $conn->query("
    SELECT 
        WEEKDAY(created_at) AS day,
        SUM(total) AS total
    FROM orders
    WHERE YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)
    GROUP BY WEEKDAY(created_at)
");

while ($r = $q->fetch_assoc()) {
    $weekly[$r['day']] = (float)$r['total'];
}

/* ======================
   MONTHLY (current year)
====================== */
$monthly = array_fill(0, 12, 0);

$q = $conn->query("
    SELECT 
        MONTH(created_at) AS m,
        SUM(total) AS total
    FROM orders
    WHERE YEAR(created_at) = YEAR(CURDATE())
    GROUP BY MONTH(created_at)
");

while ($r = $q->fetch_assoc()) {
    $monthly[$r['m'] - 1] = (float)$r['total'];
}

/* ======================
   YEARLY
====================== */
$yearlyLabels = [];
$yearlyData   = [];

$q = $conn->query("
    SELECT 
        YEAR(created_at) AS y,
        SUM(total) AS total
    FROM orders
    GROUP BY YEAR(created_at)
    ORDER BY y
");

while ($r = $q->fetch_assoc()) {
    $yearlyLabels[] = $r['y'];
    $yearlyData[]   = (float)$r['total'];
}
/* ======================
   Products by Section
====================== */

$productSections = [];
$productCounts   = [];

$query = $conn->query("
    SELECT section, COUNT(*) AS total
    FROM products
    WHERE section IS NOT NULL AND section != ''
    GROUP BY section
");

while ($row = $query->fetch_assoc()) {
    $productSections[] = $row['section'];
    $productCounts[]   = (int)$row['total'];
}

?>

