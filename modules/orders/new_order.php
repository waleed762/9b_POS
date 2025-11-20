<?php
session_start();
require_once "../../config/db.php";
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Fetch products and tables
$products = $conn->query("SELECT * FROM products");
$tables = $conn->query("SELECT * FROM restaurant_tables");

$message = '';
if(isset($_POST['submit'])){
    $table_id = $_POST['table_id'];
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];

    // Insert order without user_id
   $staff_id = $_SESSION['user_id']; // current logged-in user

$stmt_order = $conn->prepare("INSERT INTO orders (table_id, staff_id, status, created_at) VALUES (?, ?, ?, NOW())");
$status = "Pending";
$stmt_order->bind_param("iis", $table_id, $staff_id, $status);
$stmt_order->execute();
$order_id = $stmt_order->insert_id;


    // Insert order items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    for($i=0; $i<count($product_ids); $i++){
        if($quantities[$i] > 0){
            $stmt_item->bind_param("iii", $order_id, $product_ids[$i], $quantities[$i]);
            $stmt_item->execute();

            // Update product stock
            $conn->query("UPDATE products SET stock = stock - {$quantities[$i]} WHERE id = {$product_ids[$i]}");
        }
    }

    // Update table status
    $conn->query("UPDATE restaurant_tables SET status='Occupied' WHERE id='$table_id'");

    $message = "Order created successfully!";
}
?>

<div class="content">
    <div class="container">
        <h2>New Order</h2>
        <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Select Table</label>
                <select name="table_id" class="form-control" required>
                    <option value="">Select Table</option>
                    <?php while($row = $tables->fetch_assoc()): ?>
                        <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div id="order-items">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Product</label>
                        <select name="product_id[]" class="form-control" required>
                            <option value="">Select Product</option>
                            <?php
                            $products->data_seek(0); // Reset pointer
                            while($p = $products->fetch_assoc()){
                                echo "<option value='{$p['id']}'>{$p['name']} ({$p['price']})</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Quantity</label>
                        <input type="number" name="quantity[]" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-success form-control" onclick="addItem()">+</button>
                    </div>
                </div>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Place Order</button>
        </form>
    </div>
</div>

<script>
function addItem(){
    var products = `<?php
        $products->data_seek(0);
        while($p = $products->fetch_assoc()){
            echo "<option value='{$p['id']}'>{$p['name']} ({$p['price']})</option>";
        }
    ?>`;

    var html = `<div class="row mb-3">
                    <div class="col-md-6">
                        <select name="product_id[]" class="form-control" required>` + products + `</select>
                    </div>
                    <div class="col-md-4">
                        <input type="number" name="quantity[]" class="form-control" value="1" min="1" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger form-control" onclick="this.closest('.row').remove()">-</button>
                    </div>
                </div>`;
    document.getElementById('order-items').insertAdjacentHTML('beforeend', html);
}
</script>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
