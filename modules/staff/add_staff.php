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
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Start transaction
    $conn->begin_transaction();

    try {
        // 1. Insert into users table
        $stmt_user = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt_user->bind_param("ssss", $name, $email, $hashed_password, $role);
        $stmt_user->execute();
        $user_id = $stmt_user->insert_id;
        $stmt_user->close();

        // 2. Insert into staff table with foreign key
        $stmt_staff = $conn->prepare("INSERT INTO staff (user_id, position, created_at) VALUES (?, ?, NOW())");
        $stmt_staff->bind_param("is", $user_id, $role);
        $stmt_staff->execute();
        $stmt_staff->close();

        $conn->commit();
        $message = "Staff added successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error: ".$e->getMessage();
    }
}
?>

<div class="content">
    <div class="container py-5" style="max-width:600px;">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-center">Add New Staff</h4>
            </div>
            <div class="card-body">
                <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role / Position</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select Role</option>
                            <option value="Admin">Admin</option>
                            <option value="Waiter">Waiter</option>
                            <option value="Chef">Chef</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="view_staff.php" class="btn btn-secondary">Back</a>
                        <button type="submit" name="submit" class="btn btn-success">Add Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
