<header class="site-header">
  <a class="brand" href="card-list.php">
    <span>AirAsia</span>
  </a>

  <nav class="main-nav" aria-label="Main navigation">
    <a href="card-list.php">Gift Card List</a>
    <a href="redeem.php">Redeem Gift Cards</a>
    <?php if (($_SESSION['role'] ?? null) === 'Customer'): ?>
      <a href="customer-profile.php">My Profile</a>
    <?php endif; ?>
    <?php if (($_SESSION['role'] ?? null) === 'Admin'): ?>
      <a href="card-add.php">Add Gift Card</a>
      <a href="cust-add.php">Add Customer</a>
    <?php endif; ?>
  </nav>

  <?php if (($showLogout ?? true) === true): ?>
    <a class="header-link" href="logout.php">Log out</a>
  <?php endif; ?>
</header>
