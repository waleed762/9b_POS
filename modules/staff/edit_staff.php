<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php"; 
include __DIR__ . "/../../inc/sidebar.php";

if(!isset($_GET['id'])){
    header("Location: view_staff.php");
    exit;
}

$id = intval($_GET['id']);
$staff = $conn->query("SELECT * FROM staff WHERE id=$id")->fetch_assoc();
$message = '';

if(!$staff){
    echo "<div class='alert alert-danger'>Staff not found!</div>";
    include __DIR__ . "/../../inc/footer.php";
    exit;
}

if(isset($_POST['submit'])){
    $user_id = intval($_POST['user_id']);
    $position = $_POST['position'];

    $stmt = $conn->prepare("UPDATE staff SET user_id=?, position=? WHERE id=?");
    $stmt->bind_param("isi", $user_id, $position, $id);

    if($stmt->execute()){
        $message = "Staff updated successfully!";
        $staff = $conn->query("SELECT * FROM staff WHERE id=$id")->fetch_assoc();
    } else {
        $message = "Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<div class="content mt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Edit Staff</h4>
                    </div>
                    <div class="card-body">
                        <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">User ID</label>
                                <input type="number" name="user_id" value="<?= htmlspecialchars($staff['user_id']); ?>" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Position</label>
                                <input type="text" name="position" value="<?= htmlspecialchars($staff['position']); ?>" class="form-control" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="view_staff.php" class="btn btn-secondary">Back</a>
                                <button type="submit" name="submit" class="btn btn-primary">Update Staff</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
