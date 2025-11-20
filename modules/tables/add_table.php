<?php
require_once __DIR__ . '/../../config/db.php';
include __DIR__ . '/../../inc/header.php';
include __DIR__ . '/../../inc/sidebar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $table_name = $_POST['table_name'];
    $seats = $_POST['seats'];
    $status = $_POST['status'];

    $sql = "INSERT INTO restaurant_tables (table_name, seats, status, created_at) 
            VALUES ('$table_name', '$seats', '$status', NOW())";
    if ($conn->query($sql)) {
        header("Location: view_tables.php?success=1");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<style>
    .page-wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh; /* full screen cover karega */
    }
    .content {
        flex: 1; /* footer neeche rahe */
        padding: 30px;
        margin-top: 80px; /* header ke neeche gap */
    }
</style>

<div class="page-wrapper">
    <div class="content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">Add New Table</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Table Name</label>
                                    <input type="text" name="table_name" class="form-control" required placeholder="Enter Table Name">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Seats</label>
                                    <input type="number" name="seats" class="form-control" required placeholder="Number of Seats">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="Available">Available</option>
                                        <option value="Occupied">Occupied</option>
                                        <option value="Reserved">Reserved</option>
                                    </select>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="view_tables.php" class="btn btn-secondary">Back</a>
                                    <button type="submit" class="btn btn-success">Save Table</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../inc/footer.php'; ?>
</div>
