<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>9B POS System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }
    /* HEADER */
    .header {
      position: fixed;
      top: 0;
      left: 250px; /* sidebar width */
      right: 0;
      height: 60px;
      background: #212529;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
      z-index: 1000;
    }
    .header h5 {
      margin: 0;
      font-size: 18px;
    }
    /* SIDEBAR */
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      background: #343a40;
      color: #fff;
      padding-top: 20px;
    }
    .sidebar h4 {
      text-align: center;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      color: #fff;
      padding: 12px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background: #495057;
    }
    /* CONTENT */
    .content {
      margin-left: 250px;
      padding: 80px 20px 20px; /* top padding = header height */
      min-height: 100vh;
      background: #f8f9fa;
    }
    footer {
      margin-top: 30px;
      padding: 10px;
      text-align: center;
      font-size: 14px;
      background: #fff;
      border-top: 1px solid #ccc;
    }
  </style>
</head>
<body>



<!-- Header -->
<div class="header">
  <h5>9B POS System</h5>
  <span>Welcome, <?php echo $_SESSION['username'] ?? 'Guest'; ?></span>
</div>


</body>
</html>
