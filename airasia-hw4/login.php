
<?php
$pageTitle = 'AirAsia Gift Cards | Login';
$bodyClass = 'login-page';
$showLogout = false;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';
?>
  <main class="login-shell">
    <section class="login-brand">
      <img src="images/gift-card.svg"
           alt="Illustration of a gift card with a ribbon"
           class="login-art">

      <p>Explore gift cards and redeem your points.</p>
    </section>

    <section class="login-panel">
      <div class="login-form-wrap">
        <p class="eyebrow">WELCOME BACK</p>
        <h2>Login</h2>
        <p class="muted">Sign in to access your gift card account.</p>

        <?php if (($_GET['error'] ?? '') === '1'): ?>
          <p class="page-message" role="alert">
            Unable to log in. Please check your credentials and try again.
          </p>
        <?php endif; ?>

        <form action="authenticate.php" method="post">
          <div class="form-field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text"
                   placeholder="Enter your username"
                   autocomplete="username" required>
          </div>

          <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   placeholder="Enter your password"
                   autocomplete="current-password" required>
          </div>

          <button class="button button-primary button-full" type="submit">
            Login
          </button>
        </form>

      </div>
    </section>
  </main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
