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
$table = $conn->query("SELECT * FROM restaurant_tables WHERE id=$id")->fetch_assoc();
$message = '';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $seats = $_POST['seats'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE restaurant_tables SET name=?, seats=?, status=? WHERE id=?");
    $stmt->bind_param("sisi", $name, $seats, $status, $id);
    if($stmt->execute()){
        $message = "Table updated successfully!";
        $table = $conn->query("SELECT * FROM restaurant_tables WHERE id=$id")->fetch_assoc();
    } else {
        $message = "Error: ".$conn->error;
    }
    $stmt->close();
}
?>

<style>
    .content {
        margin-top: 80px; /* Header ke neeche spacing */
        display: flex;
        justify-content: center;
        align-items: flex-start; /* form top se start ho */
        min-height: calc(100vh - 80px - 60px); /* 80px header + 60px footer */
    }
    .form-card {
        width: 100%;
        max-width: 600px; /* Form ka max width */
    }
</style>

<div class="content">
    <div class="form-card">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit Table</h4>
            </div>
            <div class="card-body">
                <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Table Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($table['name']); ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seats</label>
                        <input type="number" name="seats" value="<?= $table['seats']; ?>" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Available" <?= $table['status']=="Available"?'selected':''; ?>>Available</option>
                            <option value="Occupied" <?= $table['status']=="Occupied"?'selected':''; ?>>Occupied</option>
                            <option value="Reserved" <?= $table['status']=="Reserved"?'selected':''; ?>>Reserved</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="view_tables.php" class="btn btn-secondary">Back</a>
                        <button type="submit" name="submit" class="btn btn-primary">Update Table</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
