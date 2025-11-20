<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

$id = $_GET['id'];
$message = '';

// Fetch product
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

// Update product
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, quantity=? WHERE id=?");
    $stmt->bind_param("sidii",$name,$category_id,$price,$quantity,$id);
    if($stmt->execute()){
        $message = "✅ Product updated successfully!";
    } else {
        $message = "❌ Error: ".$conn->error;
    }
}
?>

<style>
.content {
    margin-left: 250px; /* Sidebar width */
    padding: 30px 20px;
    background-color: #f4f6f9;
    min-height: 100vh;
}
.page-wrapper {
    margin-top: 70px; /* Header gap */
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    background: #fff;
    padding: 20px;
}
@media (max-width: 991px) {
    .content {
        margin-left: 0;
    }
}
</style>

<div class="content">
    <div class="page-wrapper">
        <div class="container">
            
            <h2 class="mb-4">✏️ Edit Product</h2>

            <?php if($message): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php while($cat = $categories->fetch_assoc()): ?>
                                <option value="<?= $cat['id']; ?>" <?= $cat['id']==$product['category_id']?'selected':''; ?>>
                                    <?= htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Price (Rs)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="<?= $product['quantity']; ?>" required>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" name="update" class="btn btn-primary">💾 Update Product</button>
                        <a href="view_products.php" class="btn btn-secondary">⬅️ Back</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
