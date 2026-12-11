<?php
require_once "../backend/orders_data.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vase | Orders</title>
    <link rel="stylesheet" href="orders.css">
    <link rel="stylesheet" href="manager-dashboard.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
    <a class="active" href="manager-dashboard.php">📊 Dashboard</a>
    <a href="users.php">👤 Users</a>
    <a href="products.php">🛍 Products</a>
    <a href="#">📦 Orders</a>
</aside>

<header class="navbar" id = "head">
    <!-- يسار فقط -->
    <div class="nav-left">
        <div class="menu-icon" onclick="toggleSidebar()">☰</div>
        <span class="logo">Vase</span>

    </div>

    <!-- النص فاضي أو للروابط -->
    <nav class="nav-center">
        <a class="active" href="manager-dashboard.php">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="#">Orders</a>
    </nav>

    <!-- يمين -->
    <a href="../backend/logout.php" class="logout">Logout</a>
</header>



<section class="vase-section">
    <div class="letters-container">

        <div class="letter-card" style="background-image:url('images/8.jpg');">
            <span class="outline-letter">V</span>
        </div>

        <div class="letter-card" style="background-image:url('images/10.jpg');">
            <span class="outline-letter">A</span>
        </div>

        <div class="letter-card" style="background-image:url('images/12.jpg');">
            <span class="outline-letter">S</span>
        </div>

        <div class="letter-card" style="background-image:url('images/WhatsApp Image 2025-12-01 at 19.44.55_d4609590.jpg');">
            <span class="outline-letter">E</span>
        </div>

    </div>
</section>
<div class="users-header">
    <h1 class="page-title">Manage Orders</h1>


</div>

<p class="subtitle center-subtitle">
    View, track, and manage all customer orders
</p>

<div class="cards-wrapper">
    <div class="cards">

        <!-- Total Orders -->
        <div class="stat-card">
            <div class="stat-icon blue">📦</div>
            <div class="stat-header">
                <p>Total Orders</p>
                <h2><?= $totalOrders ?></h2>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="stat-card">
            <div class="stat-icon orange">🕒</div>
            <div class="stat-header">
                <p>Pending Orders</p>
                <h2><?= $pendingOrders ?></h2>
            </div>
        </div>

        <!-- Completed Orders -->
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-header">
                <p>Completed Orders</p>
                <h2><?= $completedOrders ?></h2>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="stat-card">
            <div class="stat-icon purple">💰</div>
            <div class="stat-header">
                <p>Total Revenue</p>
                <h2><?= number_format($totalRevenue, 2) ?>  ₪</h2>
            </div>
        </div>

    </div>
</div>
<form class="users-filters" method="GET" action="orders.php#orders-table" id="orders-table">


    <!-- 🔍 Search -->
    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" name="search"
               placeholder="Search customer..."
               value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    </div>

    <!-- 📦 Status (زي ما هو) -->
    <select name="status">
        <option value="">All Status</option>
        <option value="pending">Pending</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <!-- 🗓 Date Dropdown -->
    <select name="date_filter" id="dateFilter" onchange="handleDateFilter(this)">
        <option value="">All Dates</option>
        <option value="today">Today</option>
        <option value="week">This Week</option>
        <option value="month">This Month</option>
        <option value="custom">Custom Range</option>
    </select>

    <!-- 📅 Custom Date Range -->
    <div id="customDateRange" class="date-range" style="display:none;">
        <div class="date-field">
            <label>From</label>
            <input type="date" name="from_date"
                   value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
        </div>

        <div class="date-field">
            <label>To</label>
            <input type="date" name="to_date"
                   value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
        </div>
    </div>
    <div class="range-box">
        <span class="range-title" style="text-align: center">Total Range</span>

        <div class="single-range">
            <div class="range-track" id="rangeTrack"></div>

            <input type="range"
                   id="minRange"
                   min="0"
                   max="<?= $maxTotal ?>"
                   step="<?= $rangeStep ?>"
                   value="<?= $_GET['min_total'] ?? 0 ?>">

            <input type="range"
                   id="maxRange"
                   min="0"
                   max="<?= $maxTotal ?>"
                   step="<?= $rangeStep ?>"
                   value="<?= $_GET['max_total'] ?? $maxTotal ?>">
        </div>

        <div class="range-values">
            <span>From ₪ <b id="minVal"></b></span>
            <span>To ₪ <b id="maxVal"></b></span>
        </div>

        <input type="hidden" name="min_total" id="minInput">
        <input type="hidden" name="max_total" id="maxInput">
    </div>


    <button type="submit" class="filter-btn">Apply</button>
    <a href="orders.php#orders-table"  class="clear-btn">Clear</a>

</form>

<div class="table-card" >
    <table class="users-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        <?php while ($o = $ordersResult->fetch_assoc()): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= htmlspecialchars($o['customer_name']) ?></td>
                <td><?= htmlspecialchars($o['phone']) ?></td>
                <td><?= number_format($o['total'], 2) ?> ₪</td>
                <td><?= htmlspecialchars($o['payment_method']) ?></td>
                <td>
                    <span class="badge"><?= ucfirst($o['status']) ?></span>
                </td>
                <td><?= date('Y-m-d', strtotime($o['created_at'])) ?></td>
                <td>
                    <button class="table-btn edit"
                            onclick="openViewOrder(<?= $o['id'] ?>)">
                        View
                    </button>



                    <button class="table-btn delete"
                            onclick="deleteOrder(<?= $o['id'] ?>)">
                        Delete
                    </button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>

    </table>
</div>

<!-- 👇 هون بتحطي الـ POPUP -->
<div id="viewOrderModal" class="modal">
    <div class="modal-content large-modal">

        <div id="orderDetailsContent">
            <!-- المحتوى يجي من السيرفر -->
        </div>

        <div class="modal-actions">
            <button class="primary-btn" onclick="saveOrderStatus()">Save</button>
            <button class="clear-btn" onclick="closeViewOrder()">Close</button>
        </div>

    </div>
</div>


<script src="orders.js"></script>
<script src="manager-dashboard.js"></script>
</body>
</html>
