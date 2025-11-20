<?php 
require_once __DIR__ . '/../../inc/header.php';
require_once __DIR__ . '/../../inc/sidebar.php';
?>

<div class="content text-center">
  <h2 class="mb-4">🍔 9B FastFood POS Dashboard</h2>

  <div class="row justify-content-center">

    <!-- Burgers -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4>🍔 Burgers</h4>
          <p class="text-muted">Manage burger items & sales</p>
          <a href="burgers.php" class="btn btn-primary btn-sm">View</a>
        </div>
      </div>
    </div>

    <!-- Zinger -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4>🍗 Zinger</h4>
          <p class="text-muted">Manage zinger burgers & sales</p>
          <a href="zinger.php" class="btn btn-primary btn-sm">View</a>
        </div>
      </div>
    </div>

    <!-- Sandwich -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4>🥪 Sandwich</h4>
          <p class="text-muted">Manage sandwiches & sales</p>
          <a href="sandwich.php" class="btn btn-primary btn-sm">View</a>
        </div>
      </div>
    </div>

    <!-- Chips -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4>🍟 Chips</h4>
          <p class="text-muted">Manage chips & sales</p>
          <a href="chips.php" class="btn btn-primary btn-sm">View</a>
        </div>
      </div>
    </div>

    <!-- Pizza -->
    <div class="col-md-3 mb-4">
      <div class="card shadow-sm h-100">
        <div class="card-body">
          <h4>🍕 Pizza</h4>
          <p class="text-muted">Manage pizza items & sales</p>
          <a href="pizza.php" class="btn btn-primary btn-sm">View</a>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>

<?php 
require_once __DIR__ . '/../../inc/footer.php';
?>
