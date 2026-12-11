<?php
require_once "db.php";

/* ====== COUNTS ====== */
$totalOrders = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$pendingOrders = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='pending'")->fetch_assoc()['c'];
$completedOrders = $conn->query("SELECT COUNT(*) c FROM orders WHERE status='completed'")->fetch_assoc()['c'];
// مجموع الأرباح (اختياري)
$revenueRow = $conn->query(
    "SELECT SUM(total) AS revenue FROM orders"
)->fetch_assoc();
$totalRevenue = $revenueRow['revenue'] ?? 0;




$where = "1";
if (!empty($_GET['date_filter'])) {
    switch ($_GET['date_filter']) {
        case 'today':
            $where .= " AND DATE(created_at) = CURDATE()";
            break;

        case 'week':
            $where .= " AND YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
            break;

        case 'month':
            $where .= " AND MONTH(created_at) = MONTH(CURDATE())
                        AND YEAR(created_at) = YEAR(CURDATE())";
            break;

        case 'custom':
            if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                $from = $conn->real_escape_string($_GET['from_date']);
                $to   = $conn->real_escape_string($_GET['to_date']);
                $where .= " AND DATE(created_at) BETWEEN '$from' AND '$to'";
            }
            break;
    }
}

if (!empty($_GET['status'])) {
    $status = $conn->real_escape_string($_GET['status']);
    $where .= " AND status = '$status'";
}
$maxTotalQuery = $conn->query("SELECT MAX(total) AS max_total FROM orders");
$maxTotal = (float)($maxTotalQuery->fetch_assoc()['max_total'] ?? 0);

/* احتياط لو ما في طلبات */
if ($maxTotal < 1) {
    $maxTotal = 100;
}

$min = isset($_GET['min_total']) ? (float)$_GET['min_total'] : 0;
$max = isset($_GET['max_total']) ? (float)$_GET['max_total'] : 999999;

$where .= " AND total BETWEEN $min AND $max";


/* ====== DATA ====== */
$ordersResult = $conn->query("
    SELECT 
        id,
        CONCAT(first_name,' ',last_name) AS customer_name,
        phone,
        total,
        payment_method,
        status,
        created_at
    FROM orders
    WHERE $where
    ORDER BY created_at DESC
");

