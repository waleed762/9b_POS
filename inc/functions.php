<?php
// Get table status
function get_table_status($conn, $table_id){
    $res = $conn->query("SELECT status FROM tables WHERE id='$table_id'");
    $row = $res->fetch_assoc();
    return $row['status'];
}

// Calculate total sales
function total_sales($conn, $date){
    $res = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE DATE(created_at)='$date'");
    $row = $res->fetch_assoc();
    return $row['total'] ?? 0;
}

// Low stock products
function low_stock_items($conn, $threshold=5){
    $res = $conn->query("SELECT name, stock FROM products WHERE stock<=$threshold");
    $items = [];
    while($row = $res->fetch_assoc()){
        $items[] = "{$row['name']} ({$row['stock']})";
    }
    return implode(", ", $items);
}
?>
