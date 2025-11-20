<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}
require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php";
include __DIR__ . "/../../inc/sidebar.php";

// Add Category
$message = '';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s",$name);
    if($stmt->execute()){
        $message = "Category added successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}

// Delete Category
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id=$id");
    header("Location: view_categories.php");
}

// Fetch categories
$categories = $conn->query("SELECT * FROM categories");
?>

<div class="content">
    <div class="container">
        <h2>Categories</h2>

        <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>

        <form method="POST" class="mb-3">
            <div class="input-group">
                <input type="text" name="name" class="form-control" placeholder="New Category" required>
                <button class="btn btn-primary" type="submit" name="submit">Add Category</button>
            </div>
        </form>

        <table class="table table-striped table-bordered table-responsive">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td>
                        <a href="view_categories.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
