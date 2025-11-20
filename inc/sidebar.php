<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!-- Sidebar -->
<nav class="sidebar bg-dark text-white p-3" id="sidebarMenu">
    <h4 class="text-warning mb-4">9b POS</h4>

    <a href="../dashboard/index.php" class="nav-link text-white"><i class="fa fa-home me-2"></i> Dashboard</a>
    
    <a href="../products/add_product.php" class="nav-link text-white"><i class="fa fa-plus me-2"></i> Add New Product</a>
    <a href="../products/view_products.php" class="nav-link text-white"><i class="fa fa-list me-2"></i> Product List</a>
    
    <a href="../tables/add_table.php" class="nav-link text-white"><i class="fa fa-plus-square me-2"></i> Add Table</a>
    <a href="../tables/view_tables.php" class="nav-link text-white"><i class="fa fa-table me-2"></i> View Tables</a>
    
    <a href="../staff/add_staff.php" class="nav-link text-white"><i class="fa fa-user-plus me-2"></i> Add Staff</a>
    <a href="../staff/view_staff.php" class="nav-link text-white"><i class="fa fa-users me-2"></i> View Staff</a>
    
    <a href="../orders/add_order.php" class="nav-link text-white"><i class="fa fa-plus-circle me-2"></i> Add Order</a>
    <a href="../orders/view_orders.php" class="nav-link text-white"><i class="fa fa-list-alt me-2"></i> View Orders</a>
    <a href="../orders/kitchen_orders.php" class="nav-link text-white"><i class="fa fa-utensils me-2"></i> Kitchen Orders</a>
    <a href="../orders/new_order.php" class="nav-link text-white"><i class="fa fa-shopping-cart me-2"></i> New Order</a>
    <a href="../orders/print_invoice.php" class="nav-link text-white"><i class="fa fa-print me-2"></i> Print Invoice</a>
    
    <a href="../expenses/add_expense.php" class="nav-link text-white"><i class="fa fa-money-bill-wave me-2"></i> Add Expense</a>
    <a href="../expenses/view_expenses.php" class="nav-link text-white"><i class="fa fa-wallet me-2"></i> View Expenses</a>
    
    <a href="../whatsapp/send_daily.php" class="nav-link text-white"><i class="fa fa-chart-line me-2"></i> Daily Report</a>
    
    <a href="../auth/logout.php" class="nav-link text-danger mt-3"><i class="fa fa-sign-out-alt me-2"></i> Logout</a>
</nav>

<!-- Toggle Button (mobile only) -->
<button class="btn btn-dark d-md-none position-fixed top-0 start-0 m-2" id="menuToggle">
    <i class="fa fa-bars"></i>
</button>

<style>
/* Sidebar Default (Desktop) */
.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    overflow-y: auto;
    transition: all 0.3s ease-in-out;
    z-index: 1050;
}

/* Main content margin for desktop */
.content {
    margin-left: 250px;
    padding: 20px;
}

/* Mobile view */
@media (max-width: 768px) {
    .sidebar {
        left: -260px; /* hide sidebar */
    }
    .sidebar.show {
        left: 0; /* show on toggle */
    }
    .content {
        margin-left: 0; /* content full width on mobile */
    }
}
</style>

<script>
document.getElementById("menuToggle").addEventListener("click", function () {
    document.getElementById("sidebarMenu").classList.toggle("show");
});
</script>
