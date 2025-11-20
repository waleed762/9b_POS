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
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    if($stmt->execute()){
        $message = "Category added successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
    $stmt->close();
}
?>

<div class="content">
    <div class="container">
        <h2>Add Category</h2>
        <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Category Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Add Category</button>
        </form>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
