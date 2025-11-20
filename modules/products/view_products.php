<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

$message = '';

// Add Product
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, quantity) VALUES (?,?,?,?)");
    $stmt->bind_param("sidi",$name,$category_id,$price,$quantity);
    if($stmt->execute()){
        $message = "✅ Product added successfully!";
    } else {
        $message = "❌ Error: ".$conn->error;
    }
}

// Delete Product
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: view_products.php");
}

// Fetch products
$products = $conn->query("SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN categories c ON p.category_id=c.id
                          ORDER BY p.id DESC");

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories");
?>

<style>
/* Main Content */
.content {
    margin-left: 250px; /* sidebar width */
    padding: 30px 20px;
    background-color: #f4f6f9;
    min-height: 100vh;
}

/* Add spacing for header */
.page-wrapper {
    margin-top: 70px;
}

/* Card Styling */
.card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    background: #fff;
}

/* Table Styling */
.table thead th {
    background-color: #343a40;
    color: #fff;
    font-weight: 500;
}

.table-hover tbody tr:hover {
    background-color: #f1f3f5;
}

/* Responsive fix */
@media (max-width: 991px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
}
</style>

<div class="content">
    <div class="page-wrapper">
        <div class="container py-4">

            <h2 class="mb-4">📦 Products</h2>

            <?php if($message): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Add Product Form -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" class="row g-3 align-items-center">
                        <div class="col-md-3">
                            <input type="text" name="name" class="form-control" placeholder="Product Name" required>
                        </div>
                        <div class="col-md-3">
                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php while($cat = $categories->fetch_assoc()): ?>
                                    <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="quantity" class="form-control" placeholder="Quantity" value="0" required>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="add" class="btn btn-primary w-100">➕ Add</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price (Rs)</th>
                                    <th>Quantity</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($products->num_rows > 0): ?>
                                    <?php while($row = $products->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td><?= htmlspecialchars($row['name']); ?></td>
                                            <td><?= htmlspecialchars($row['category_name']); ?></td>
                                            <td><?= number_format($row['price'],2); ?></td>
                                            <td><?= isset($row['quantity']) ? $row['quantity'] : 0; ?></td>
                                            <td>
                                                <a href="edit_product.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning me-1">✏️ Edit</a>
                                                <a href="view_products.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">No products found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
