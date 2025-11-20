<?php
session_start();
require_once "../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Fetch orders
$sql = "
    SELECT o.id AS order_id, t.name AS table_name, o.total_amount, o.created_at
    FROM orders o
    JOIN restaurant_tables t ON o.table_id = t.id
    ORDER BY o.id DESC
";
$res = $conn->query($sql);
?>

<div class="content mt-5">
    <div class="container" style="max-width:900px;">
        <h4 class="text-center mb-4">Orders</h4>
        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Table</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($order = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= $order['order_id'] ?></td>
                        <td><?= htmlspecialchars($order['table_name']) ?></td>
                        <td><?= number_format($order['total_amount'],2) ?></td>
                        <td><?= $order['created_at'] ?></td>
                        <td>
                            <a href="print_invoice.php?order_id=<?= $order['order_id'] ?>" class="btn btn-sm btn-primary" target="_blank">View / Print Invoice</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "../../inc/footer.php"; ?>
