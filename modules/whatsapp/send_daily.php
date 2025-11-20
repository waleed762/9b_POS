<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}
require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Fetch today's orders summary
$today = date('Y-m-d');
$orders = $conn->query("
    SELECT 
        o.id, 
        t.name as table_name, 
        u.name as waiter, 
        COUNT(oi.id) as items_count
    FROM orders o
    LEFT JOIN restaurant_tables t ON o.table_id=t.id
    LEFT JOIN users u ON o.staff_id=u.id
    LEFT JOIN order_items oi ON o.id=oi.order_id
    WHERE DATE(o.created_at)='$today'
    GROUP BY o.id
    ORDER BY o.created_at DESC
");

// Simulate WhatsApp Send
$message = '';
if(isset($_POST['send'])){
    $message = "WhatsApp report sent successfully (simulation).";
}
?>

<div class="content mt-5">
    <div class="container" style="max-width:800px;">
        <h2 class="text-center mb-4">Daily WhatsApp Report</h2>

        <?php if($message): ?>
            <div class="alert alert-success shadow-sm text-center"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" class="text-center mb-4">
            <button type="submit" name="send" class="btn btn-success">Send WhatsApp Report</button>
        </form>

        <div class="table-responsive shadow-sm">
            <table class="table table-striped table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Table</th>
                        <th>Waiter</th>
                        <th>Total Items</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($orders->num_rows > 0): ?>
                        <?php while($row = $orders->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['table_name'] ?? 'N/A'); ?></td>
                                <td><?= htmlspecialchars($row['waiter'] ?? 'N/A'); ?></td>
                                <td><?= $row['items_count']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">No orders found for today.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
