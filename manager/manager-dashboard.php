<?php
require_once "../backend/dashboard.php";
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta charset="UTF-8">
    <title>Vase | Manager Dashboard</title>
    <link rel="stylesheet" href="manager-dashboard.css">
</head>
<body>

<header class="navbar" id = "head">
    <!-- يسار فقط -->
    <div class="nav-left">
        <div class="menu-icon" onclick="toggleSidebar()">☰</div>
        <span class="logo">Vase</span>

    </div>

    <!-- النص فاضي أو للروابط -->
    <nav class="nav-center">
        <a class="active">Dashboard</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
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
<div class="container">
    <aside class="sidebar" id="sidebar">
        <a class="active">📊 Dashboard</a>
        <a href="users.php">👤 Users</a>
        <a href="products.php">🛍 Products</a>
        <a href="orders.php">📦 Orders</a>
    </aside>

    <div class="overlay" id="overlay"></div>


    <main class="content">
        <div class="dashboard-header">
            <!-- يسار: الكبسات -->
            <div class="header-actions">
                <button class="action-btn" id="btnAddProduct">➕ Add Product</button>
                <button class="action-btn" id="btnUsers">👤 Users</button>
                <button class="action-btn" id="btnOrders">📦 Orders</button>
            </div>

            <!-- النص بالنص -->
            <div class="header-text">
                <h1>Manager Dashboard</h1>
                <p class="subtitle">
                    Welcome back, <?= htmlspecialchars($_SESSION['manager_name'] ?? 'Admin') ?>
                </p>
            </div>

            <!-- يمين: فراغ للتوازن -->
            <div class="header-spacer"></div>
        </div>




        <div class="cards">
            <div class="stat-card">
                <div class="stat-header">
                    <p>Total Users</p>
                    <div class="icon blue">👤</div>
                </div>
                <h2><?= $usersCount ?></h2>
                <span class="positive">↑ Active users</span>
            </div>


            <div class="stat-card">
                <div class="stat-header">
                    <p>Total Products</p>
                    <div class="icon green">🛍</div>
                </div>
                <h2><?= $productsCount ?></h2>
                <span class="positive">↑ Available products</span>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <p>Total Orders</p>
                    <div class="icon orange">📦</div>
                </div>
                <h2><?= $ordersCount ?></h2>
                <span class="positive">↑ New orders</span>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <p>Total Revenue</p>
                    <div class="icon purple">💰</div>
                </div>
                <h2><?= number_format($totalRevenue, 2) ?> ₪</h2>
                <span class="positive">↑ This month</span>
            </div>



        </div>
        <section class="charts-grid">
            <div class="chart-box big">
                <div class="chart-header">
                    <h3>Revenue Trends</h3>
                    <div class="chart-tabs">
                        <span class="active" data-type="weekly">Weekly</span>
                        <span data-type="monthly">Monthly</span>
                        <span data-type="yearly">Yearly</span>
                    </div>

                </div>

                <canvas id="ordersChart" height="120"></canvas>

            </div>

            <div class="chart-box small">
                <h3>Products by Category</h3>
                <canvas id="productsChart"></canvas>
            </div>
        </section>





        <section class="table-section">
            <h2>Recent Orders</h2>

            <table>
                <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($order = $recentOrders->fetch_assoc()) { ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td>
                            <?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?>
                        </td>
                        <td><?= number_format($order['total'], 2) ?> ₪</td>
                        <td><?= $order['created_at'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </section>



    </main>
</div>

<script>
    window.dashboardData = {
        weekly: {
            labels: ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"],
            data: <?= json_encode($weekly) ?>
        },
        monthly: {
            labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"],
            data: <?= json_encode($monthly) ?>
        },
        yearly: {
            labels: <?= json_encode($yearlyLabels) ?>,
            data: <?= json_encode($yearlyData) ?>
        }
    };
</script>

<script>
    window.dashboardData = {
        productSections: <?= json_encode($productSections) ?>,
        productCounts: <?= json_encode($productCounts) ?>
    };
</script>




<script src="manager-dashboard.js"></script>




</body>
</html>
