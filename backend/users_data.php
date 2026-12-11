<?php
require_once "db.php";

/* ======================
   Statistics
====================== */

// عدد الزبائن (users فقط)
$totalCustomers = $conn->query(
    "SELECT COUNT(*) c FROM users"
)->fetch_assoc()['c'];

// مستخدمين جدد آخر 7 أيام (users فقط)
$newUsers = $conn->query(
    "SELECT COUNT(*) c FROM users
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
)->fetch_assoc()['c'];

// عدد المدراء
$totalManagers = $conn->query(
    "SELECT COUNT(*) c FROM managers"
)->fetch_assoc()['c'];


/* ======================
   Search + Sorting
====================== */

$search = $_GET['search'] ?? '';
$sort   = $_GET['sort']   ?? 'newest';

$safeSearch = $conn->real_escape_string($search);

/* ترتيب افتراضي */
$orderBy = "created_at DESC";

switch ($sort) {
    case 'newest':
        $orderBy = "created_at DESC";
        break;

    case 'oldest':
        $orderBy = "created_at ASC";
        break;

    case 'username_asc':
        $orderBy = "display_name ASC";
        break;

    case 'username_desc':
        $orderBy = "display_name DESC";
        break;
}


/* ======================
   Main Query (Users + Managers)
====================== */

$sql = "
    SELECT 
        id,
        username AS display_name,
        email,
        'customer' AS role,
        created_at
    FROM users

    UNION ALL

    SELECT
        id,
        name AS display_name,
        email,
        role,
        created_at
    FROM managers
";

/* Search */
if ($search !== '') {
    $sql = "
        SELECT * FROM (
            SELECT 
                id,
                username AS display_name,
                email,
                'customer' AS role,
                created_at
            FROM users

            UNION ALL

            SELECT
                id,
                name AS display_name,
                email,
                role,
                created_at
            FROM managers
        ) AS all_accounts
        WHERE display_name LIKE '%$safeSearch%'
           OR email LIKE '%$safeSearch%'
    ";
}

/* Sorting */
$sql .= " ORDER BY $orderBy";

/* Execute */
$usersResult = $conn->query($sql);
