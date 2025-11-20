<?php
session_start();
require_once "../../config/db.php";
include __DIR__ . "/../../inc/sidebar.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Check if order_id is provided
if(!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    include "../../inc/header.php"; // header first for proper layout
    ?>
    <div class="content mt-5">
        <div class="container text-center">
            <div class="alert alert-warning shadow-sm" style="max-width:500px; margin:auto;">
                <h4 class="mb-2">No order selected!</h4>
                <p>Please select an order to view its invoice.</p>
                <a href="view_orders.php" class="btn btn-primary mt-2">Go Back to Orders</a>
            </div>
        </div>
    </div>
    <?php
    include "../../inc/footer.php";
    exit;
}

$order_id = intval($_GET['order_id']);

// Fetch order with table info and staff name
$order_query = "
    SELECT 
        o.id, 
        o.total_amount, 
        o.created_at, 
        t.name AS table_name, 
        u.name AS staff_name
    FROM orders o
    JOIN restaurant_tables t ON o.table_id = t.id
    LEFT JOIN users u ON o.staff_id = u.id
    WHERE o.id = ?
";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

// Order not found
if(!$order){
    include "../../inc/header.php"; 
    ?>
    <div class="content mt-5">
        <div class="container text-center">
            <div class="alert alert-danger shadow-sm" style="max-width:500px; margin:auto;">
                <h4 class="mb-2">Order not found!</h4>
                <p>The order you are looking for does not exist.</p>
                <a href="view_orders.php" class="btn btn-primary mt-2">Go Back to Orders</a>
            </div>
        </div>
    </div>
    <?php
    include "../../inc/footer.php";
    exit;
}

// Fetch order items
$items_stmt = $conn->prepare("SELECT oi.*, p.name, p.price FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items = $items_stmt->get_result();

include "../../inc/header.php";
?>

<div class="content mt-4">
    <div class="container">
        <h4 class="mb-4">Invoice - Order #<?= $order['id'] ?></h4>
        <div class="row mb-3">
            <div class="col-md-4"><strong>Table:</strong> <?= htmlspecialchars($order['table_name']); ?></div>
            <div class="col-md-4"><strong>Staff:</strong> <?= htmlspecialchars($order['staff_name'] ?? 'N/A'); ?></div>
            <div class="col-md-4"><strong>Date:</strong> <?= $order['created_at'] ?></div>
        </div>

        <table class="table table-bordered shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
            <?php while($item = $items->fetch_assoc()): ?>
                <?php $amount = $item['quantity'] * $item['price']; ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']); ?></td>
                    <td><?= $item['quantity']; ?></td>
                    <td><?= number_format($item['price'],2); ?></td>
                    <td><?= number_format($amount,2); ?></td>
                </tr>
            <?php endwhile; ?>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th><?= number_format($order['total_amount'],2); ?></th>
                </tr>
            </tbody>
        </table>

        <div class="mt-4 text-center">
            <a href="view_orders.php" class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>
</div>

<?php
$items_stmt->close();
$stmt->close();
include "../../inc/footer.php";
?>
