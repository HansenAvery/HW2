<header class="site-header">
  <a class="brand" href="card-list.php">
    <span>AirAsia</span>
  </a>

  <nav class="main-nav" aria-label="Main navigation">
    <a href="card-list.php">Gift Card List</a>
    <a href="card-add.php">Add Gift Card</a>
  </nav>

  <?php if (($showLogout ?? true) === true): ?>
    <a class="header-link" href="login.php">Log out</a>
  <?php endif; ?>
</header>
