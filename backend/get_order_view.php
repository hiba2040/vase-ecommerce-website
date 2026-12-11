<?php
require_once "db.php";


$orderId = (int)($_GET['id'] ?? 0);

$orderQ = $conn->query("SELECT * FROM orders WHERE id=$orderId");
if ($orderQ->num_rows === 0) exit;

$order = $orderQ->fetch_assoc();
$itemsQ = $conn->query("
    SELECT 
        oi.product_id,
        oi.quantity,
        oi.price,
        p.title,
        p.stock
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $orderId
");

?><div class="order-popup-header">
    <div>
        <h3>Order #<?= $order['id'] ?></h3>
        <span class="muted"><?= date('Y-m-d', strtotime($order['created_at'])) ?></span>
    </div>

    <select id="orderStatus" class="status-select">
        <?php foreach (['pending','completed','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>>
                <?= ucfirst($s) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>

<div class="order-section">
    <div class="info-row">
        <span class="label">Payment</span>
        <span class="value"><?= htmlspecialchars($order['payment_method']) ?></span>
    </div>

    <div class="info-row">
        <span class="label">Total&nbsp;&nbsp; &nbsp;</span>
        <span class="value highlight"><?= number_format($order['total'],2) ?> ₪</span>
    </div>
</div>
<h4 class="section-title">Customer</h4>

<div class="order-section">
    <div class="info-row">
        <span class="label">Name&nbsp;&nbsp;&nbsp;</span>
        <span class="value"><?= htmlspecialchars($order['first_name'].' '.$order['last_name']) ?></span>
    </div>

    <div class="info-row">
        <span class="label">Phone&nbsp;&nbsp;</span>
        <span class="value"><?= htmlspecialchars($order['phone']) ?></span>
    </div>

    <div class="info-row">
        <span class="label">Address</span>
        <span class="value">
            <?= htmlspecialchars($order['country'].' - '.$order['city'].' - '.$order['address']) ?>
        </span>
    </div>
</div>
<h4 class="section-title">Items</h4>

<table class="users-table">
    <thead>
    <tr>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($i = $itemsQ->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($i['title']) ?></td>
            <td>
                <?php if ($i['stock'] <= 0): ?>
                    <span class="out-stock-badge">Out of stock</span>

                <?php elseif ($i['quantity'] > $i['stock']): ?>
                    <span class="low-stock-badge">
            Requested <?= $i['quantity'] ?> / Available <?= $i['stock'] ?>
        </span>

                <?php else: ?>
                    <?= $i['quantity'] ?>
                <?php endif; ?>
            </td>


            <td><?= number_format($i['price'],2) ?> ₪</td>
            <td><?= number_format($i['price']*$i['quantity'],2) ?> ₪</td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<input type="hidden" id="currentOrderId" value="<?= $order['id'] ?>">
