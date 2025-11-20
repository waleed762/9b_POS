<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");

$message = '';
if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, stock) VALUES (?,?,?,?)");
    $stmt->bind_param("sidi", $name, $category_id, $price, $stock);
    if ($stmt->execute()) {
        $message = "✅ Product added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<style>
/* Main content */
.content {
    margin-left: 250px; /* sidebar width */
    padding: 30px 20px;
    background-color: #f4f6f9;
    min-height: 100vh;
}

/* Add top space for header */
.page-wrapper {
    margin-top: 70px; /* header ka gap */
}

/* Card */
.card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    background: #fff;
}

/* Button */
.btn-primary {
    background-color: #0d6efd;
    border: none;
    font-weight: 500;
    padding: 10px;
}

.btn-primary:hover {
    background-color: #0b5ed7;
}

/* Responsive */
@media (max-width: 991px) {
    .content {
        margin-left: 0;
        padding: 20px;
    }
}

@media (max-width: 576px) {
    .card h3 {
        font-size: 1.2rem;
    }
}
</style>

<div class="content">
    <div class="page-wrapper">
        <div class="container" style="max-width: 800px;">
            <div class="card p-4">
                <h3 class="mb-4 text-center">➕ Add New Product</h3>

                <?php if ($message): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <?= $message ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form method="POST" class="row g-3">
                    <div class="col-lg-6 col-md-6 col-12">
                        <label class="form-label">Menu Item Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Zinger Burger" required>
                    </div>
                    <div class="col-lg-6 col-md-6 col-12">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            <?php while ($row = $categories->fetch_assoc()): ?>
                                <option value="<?= $row['id']; ?>"><?= htmlspecialchars($row['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <label class="form-label">Price (Rs)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" placeholder="0" value="0" required>
                    </div>
                    <div class="col-lg-4 col-md-12 col-12 d-flex align-items-end">
                        <button type="submit" name="submit" class="btn btn-primary w-100">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
