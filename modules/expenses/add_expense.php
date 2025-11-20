<?php
session_start();
require_once "../../config/db.php";
include __DIR__ . "/../../inc/sidebar.php";

if(isset($_POST['add'])){
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $note = $_POST['note'];
    $conn->query("INSERT INTO expenses (type,amount,note) VALUES ('$type','$amount','$note')");
    $msg="Expense Added";
}

include "../../inc/header.php";
?>
<h4>Add Expense</h4>
<?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
<form method="post">
<input type="text" name="type" class="form-control mb-2" placeholder="Expense Type" required>
<input type="number" step="0.01" name="amount" class="form-control mb-2" placeholder="Amount" required>
<textarea name="note" class="form-control mb-2" placeholder="Note"></textarea>
<button class="btn btn-primary" name="add">Add Expense</button>
</form>
<?php include "../../inc/footer.php"; ?>
