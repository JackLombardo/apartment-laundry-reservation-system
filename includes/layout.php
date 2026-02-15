<?php
require_once __DIR__ . "/auth.php";

function renderHeader(string $title): void { ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo h($title); ?></title>
  <link rel="stylesheet" href="public/style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
  <div class="page">
    <header class="topbar">
      <div class="brand">Apartment Laundry Reservation System</div>
      <nav class="nav">
        <?php if (!empty($_SESSION["userId"])): ?>
          <span class="pill"><?php echo h($_SESSION["name"] ?? "User"); ?> (<?php echo h($_SESSION["role"] ?? ""); ?>)</span>
          <?php if (($_SESSION["role"] ?? "") === "tenant"): ?>
            <a href="tenantDashboard.php">Dashboard</a>
            <a href="myReservations.php">My Reservations</a>
          <?php else: ?>
            <a href="managerDashboard.php">Manager</a>
          <?php endif; ?>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        <?php endif; ?>
      </nav>
    </header>
    <main class="content">
<?php }

function renderFooter(): void { ?>
    </main>
    <footer class="footer">Basic demo project (PHP + MySQL + Sessions + Regex + jQuery/AJAX)</footer>
  </div>
</body>
</html>
<?php } 
