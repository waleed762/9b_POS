<?php
session_start();
require_once "../../config/db.php";
include __DIR__ . "/../../inc/sidebar.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

// Fetch free tables
$tables = $conn->query("SELECT * FROM restaurant_tables WHERE status='Available'");
$products = $conn->query("SELECT * FROM products");

if(isset($_POST['submit'])){
    $table = intval($_POST['table']);
    $total = 0;
    $staff_id = intval($_SESSION['user_id']); // Make sure this exists in users table

    // Insert order
    $conn->query("INSERT INTO orders (table_id, staff_id, total_amount) VALUES ('$table','$staff_id',0)");
    $order_id = $conn->insert_id;

    foreach($_POST['product'] as $pid => $qty){
        $qty = intval($qty);
        if($qty > 0){
            $price = floatval($_POST['price'][$pid]);
            $amount = $price * $qty;
            $total += $amount;

            $conn->query("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id','$pid','$qty','$price')");
            $conn->query("UPDATE products SET stock=stock-$qty WHERE id='$pid'");
        }
    }

    // Update total and table status
    $conn->query("UPDATE orders SET total_amount='$total' WHERE id='$order_id'");
    $conn->query("UPDATE restaurant_tables SET status='Occupied' WHERE id='$table'");

    // Redirect to print invoice
    header("Location: print_invoice.php?order_id=$order_id");
    exit;
}

include "../../inc/header.php";
?>

<div class="content mt-4">
    <h4>Add Order</h4>
    <form method="post">
        <select name="table" class="form-control mb-2" required>
            <option value="">Select Table</option>
            <?php while($t = $tables->fetch_assoc()): ?>
                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endwhile; ?>
        </select>

        <table class="table table-bordered">
            <tr><th>Product</th><th>Price</th><th>Qty</th></tr>
            <?php while($p = $products->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']); ?></td>
                <td>
                    <?= $p['price']; ?>
                    <input type="hidden" name="price[<?= $p['id']; ?>]" value="<?= $p['price']; ?>">
                </td>
                <td><input type="number" name="product[<?= $p['id']; ?>]" value="0" min="0" class="form-control"></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <button class="btn btn-primary" name="submit">Place Order</button>
    </form>
</div>

<?php include "../../inc/footer.php"; ?>
