<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Update order status if requested
if(isset($_GET['complete'])){
    $id = intval($_GET['complete']);
    $conn->query("UPDATE orders SET status='Completed' WHERE id=$id");
    header("Location: kitchen_orders.php");
    exit;
}

// Fetch all pending orders with table and staff info
$orders = $conn->query("
    SELECT 
        o.*, 
        t.name AS table_name, 
        s.user_id AS waiter_id, 
        s.position AS waiter_position
    FROM orders o
    LEFT JOIN restaurant_tables t ON o.table_id = t.id
    LEFT JOIN staff s ON o.staff_id = s.id
    WHERE o.status='Pending'
    ORDER BY o.created_at DESC
");
?>

<div class="content">
    <div class="container">
        <h2 class="text-center mb-4">Kitchen Orders / KOT</h2>

        <?php if($orders->num_rows == 0): ?>
            <p class="text-center">No pending orders.</p>
        <?php else: ?>
            <?php $current_order = 0; ?>
            <?php while($order = $orders->fetch_assoc()): ?>
                <?php
                    // Start new order table
                    if($current_order != $order['id']){
                        if($current_order != 0) echo "</table><hr>";
                        echo "<h5>Order #{$order['id']} | Table: {$order['table_name']} | Waiter: Staff ID {$order['waiter_id']} ({$order['waiter_position']}) | Total: {$order['total_amount']}</h5>";
                        echo "<table class='table table-bordered text-center'><tr><th>Product</th><th>Quantity</th></tr>";
                        $current_order = $order['id'];
                    }

                    // Fetch items for this order
                    $items = $conn->query("
                        SELECT oi.*, p.name AS product_name 
                        FROM order_items oi 
                        LEFT JOIN products p ON oi.product_id=p.id 
                        WHERE oi.order_id=".$order['id']
                    );
                    while($item = $items->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']); ?></td>
                        <td><?= $item['quantity']; ?></td>
                    </tr>
                <?php endwhile; ?>
                
                <tr>
                    <td colspan="2">
                        <?php if($order['status'] == 'Pending'): ?>
                            <a href="kitchen_orders.php?complete=<?= $order['id']; ?>" class="btn btn-sm btn-success">Mark Completed</a>
                        <?php else: ?>
                            Completed
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
