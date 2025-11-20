<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: /9b_POS/modules/auth/login.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";
include __DIR__ . "/../../inc/header.php"; 
include __DIR__ . "/../../inc/sidebar.php";

// Fetch all staff
$staffs = $conn->query("SELECT * FROM staff ORDER BY id DESC");
?>

<div class="content">
    <div class="container">
        <h2>Staff List</h2>
        <table class="table table-striped table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Position</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $staffs->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['user_id']); ?></td>
            <td><?= htmlspecialchars($row['position']); ?></td>
            <td>
                <a href="edit_staff.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="view_staff.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this staff?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
