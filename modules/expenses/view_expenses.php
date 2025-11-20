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
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO expenses (title, amount, date) VALUES (?,?,?)");
    $stmt->bind_param("sds",$title,$amount,$date);
    if($stmt->execute()){
        $message = "Expense added successfully!";
    } else {
        $message = "Error: ".$conn->error;
    }
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM expenses WHERE id=$id");
    header("Location: view_expenses.php");
}

$expenses = $conn->query("SELECT * FROM expenses ORDER BY date DESC");
?>

<div class="content">
    <div class="container">
        <h2>Expenses</h2>

        <?php if($message) echo "<div class='alert alert-success'>$message</div>"; ?>

        <form method="POST" class="mb-3">
            <div class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="title" class="form-control" placeholder="Expense Title" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
                </div>
                <div class="col-md-3">
                    <input type="date" name="date" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="submit" class="btn btn-primary w-100">Add Expense</button>
                </div>
            </div>
        </form>

        <table class="table table-striped table-bordered table-responsive">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $expenses->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['title']; ?></td>
                    <td><?= $row['amount']; ?></td>
                    <td><?= $row['date']; ?></td>
                    <td>
                        <a href="view_expenses.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this expense?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . "/../../inc/footer.php"; ?>
