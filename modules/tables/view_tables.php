<?php
require_once __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../inc/header.php';
include __DIR__ . '/../../inc/sidebar.php';
?>

<style>
    /* Header height fix */
    .content {
        margin-top: 100px;  /* header की height जितना gap */
        padding: 20px;
    }
    @media (max-width: 768px) {
        .content {
            margin-top: 120px; /* छोटे screen पर थोड़ा extra gap */
            padding: 15px;
        }
    }
</style>

<?php
// Fetch all tables
$sql = "SELECT * FROM restaurant_tables ORDER BY id DESC";
$result = $conn->query($sql);
?>

<div class="content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h4 class="mb-2">Restaurant Tables</h4>
            <a href="add_table.php" class="btn btn-primary btn-sm">+ Add Table</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered text-center align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Table Name</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo $row['seats']; ?></td>
                                    <td>
                                        <?php if ($row['status'] == 'available'): ?>
                                            <span class="badge bg-success">Available</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Occupied</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date("d M Y H:i", strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="edit_table.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm me-1">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <a href="delete_table.php?id=<?php echo $row['id']; ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Are you sure you want to delete this table?');">
                                           <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">No tables found</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
